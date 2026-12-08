"""Exercise assignment flows over HTTP against an empty, dedicated test database."""

import argparse
import html
import http.cookiejar
import io
import re
import urllib.error
import urllib.parse
import urllib.request
import uuid
import zipfile
from pathlib import Path


class Client:
    def __init__(self, base):
        self.base = base
        self.browser = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar())
        )

    def request(self, path, data=None, upload=None, status=200):
        headers = {}
        if upload:
            boundary = uuid.uuid4().hex
            fields = [
                f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"\r\n\r\n{value}\r\n'.encode()
                for key, value in data.items()
            ]
            fields.extend([
                f'--{boundary}\r\nContent-Disposition: form-data; name="excel_file"; filename="{upload.name}"\r\n'
                'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\r\n\r\n'.encode(),
                upload.read_bytes(),
                f'\r\n--{boundary}--\r\n'.encode(),
            ])
            payload = b''.join(fields)
            headers['Content-Type'] = f'multipart/form-data; boundary={boundary}'
        else:
            payload = None if data is None else urllib.parse.urlencode({key + '[]' if isinstance(value, list) else key: value
                                                           for key, value in data.items()}, doseq=True).encode()
        request = urllib.request.Request(self.base + path, payload, headers)
        try:
            result = self.browser.open(request)
        except urllib.error.HTTPError as error:
            result = error
        with result:
            body = result.read()
            assert result.status == status, (path, result.status, body[:800])
            assert b'Fatal error' not in body and b'Warning</b>' not in body, (path, body[:800])
            return body if body.startswith(b'PK') else body.decode()

    def token(self, path):
        page = self.request(path)
        return html.unescape(re.search(r'name="_csrf" value="([^"]+)"', page)[1])

    def login(self, email):
        result = self.request('/login', {'_csrf': self.token('/login'), 'email': email, 'password': 'Fixture-only-123'})
        assert 'Connexion réussie' in result or 'Connexion reussie' in result
        return result

    def post(self, path, token_path, **data):
        return self.request(path, data | {'_csrf': self.token(token_path)})


def task(page, customer):
    rows = re.findall(r'<tr.*?</tr>', page, re.S)
    row = next(row for row in rows if customer in row)
    return re.search(r'work_item_id=(\d+)', row)[1]


def run(base, fixtures):
    admin, first, second, manager = (Client(base) for _ in range(4))
    admin.login(' ADMIN@EXAMPLE.TEST ')
    first.login('first@example.test')
    second.login('SECOND@EXAMPLE.TEST')
    manager.login('responsable@example.test')
    dup = admin.post('/users/store', '/users/create',
                     full_name='Doublon', email=' FIRST@example.test ', role='agent', is_active='1')
    assert 'est déjà utilisée' in dup
    print('OK — connexion avec différentes casses et refus du doublon')

    assigned = admin.post('/customers/assign', '/customers', customer_ids=['CLIENT-001', 'CLIENT-002'],
                          assigned_user_id='2', target_campaign='Relance')
    assert '2 nouvelle(s)' in assigned
    page = first.request('/work-items')
    id1, id2 = task(page, 'CLIENT-001'), task(page, 'CLIENT-002')
    second.request('/reports/create?work_item_id=' + id1, status=404)
    second.request('/reports/store', {'_csrf': second.token('/work-items'), 'work_item_id': id1}, status=404)
    assert 'CLIENT-001' not in second.request('/work-items?agent_user_id=2&progress_status=all')
    assert 'Bases de travail par agent' in manager.request('/work-items?agent_user_id=2')
    assert 'CLIENT-001' in admin.request('/work-items?service_id=SERVICE-001&gpon_plan=Initial')
    assert 'CLIENT-002' not in admin.request('/work-items?service_id=SERVICE-001&gpon_plan=Initial')
    print('OK — affectation multiple, périmètre SQL agent, vue admin et filtres')

    assert '1 nouvelle(s)' in manager.post('/customers/assign', '/customers',
        customer_ids=['CLIENT-001'], assigned_user_id='3', target_campaign='Contrôle')

    def upload(name, agent='2', transfer=''):
        return admin.request('/work-items/import', {
            '_csrf': admin.token('/work-items/import'), 'campaign': 'Relance',
            'assigned_user_id': agent, 'transfer': transfer,
        }, fixtures / name)

    imported = upload('initial.xlsx')
    assert '1 ligne(s) importée(s), 1 mise(s) à jour' in imported
    page = first.request('/work-items')
    assert task(page, 'CLIENT-001') == id1 and 'CLIENT-003' in page
    assert 'Adresse actualisée' in page and 'Adresse initiale' not in page
    assert 'Adresse actualisée' in second.request('/work-items?campaign=Contr%C3%B4le')
    details = first.request('/reports/create?work_item_id=' + id1)
    assert 'Adresse actualisée' in details and 'Évolué' in details
    client_path = '/customers/show?customer_id=CLIENT-001'
    admin.post('/customers/start-date', client_path, customer_id='CLIENT-001', start_date='2020-06-13')
    again = upload('blank.xlsx')
    assert '0 ligne(s) importée(s), 1 mise(s) à jour' in again
    profile = admin.request(client_path)
    assert '13/06/2020' in profile and 'Adresse actualisée' in profile
    assert 'CLIENT-003' in first.request('/work-items')
    assert task(first.request('/work-items'), 'CLIENT-001') == id1
    print('OK — import XLSX, actualisation centrale, cellules vides, date manuelle et idempotence des tâches ouvertes')

    create_path = '/reports/create?work_item_id=' + id1
    counter = r'name="call_attempts" value="{}" min="1" max="\d+" readonly'
    assert re.search(counter.format(1), first.request(create_path))
    store_fields = {'_csrf': first.token(create_path), 'work_item_id': id1}
    invalid_attempts = [{}, *({'call_attempts': value} for value in ('0', '-1', '1.5', '2abc', '2147483648', ['2']))]
    for fields in invalid_attempts:
        first.request('/reports/store', store_fields | fields, status=422)
    invalid = first.request('/reports/store', {
        '_csrf': first.token('/work-items'), 'work_item_id': id1,
        'customer_feedback': 'x' * 67000, 'call_attempts': '1',
    })
    assert 'reste en attente' in invalid
    assert task(first.request('/work-items'), 'CLIENT-001') == id1
    saved = first.post('/reports/store', '/work-items', work_item_id=id1,
                       package_name='Évolué', customer_feedback='Retour synthétique', satisfaction_level='4',
                       call_attempts='3')
    assert 'Rapport enregistré' in saved and 'CLIENT-001' not in saved
    assert 'CLIENT-001' not in first.request('/work-items?progress_status=completed')
    personal = first.request('/reports')
    assert 'CLIENT-001' in personal and 'CLIENT-001' not in second.request('/reports')
    report_row = next(row for row in re.findall(r'<tr.*?</tr>', personal, re.S) if 'CLIENT-001' in row)
    edit_path = html.unescape(re.search(r'href="([^"]+)">Modifier</a>', report_row)[1])
    edit_page = first.request(edit_path)
    assert re.search(counter.format(3), edit_page)
    update_fields = {
        name: html.unescape(value)
        for name, value in re.findall(r'<input type="hidden" name="([^"]+)" value="([^"]*)"', edit_page)
    }
    for fields in invalid_attempts:
        first.request('/reports/update', update_fields | fields, status=422)
    assert re.search(counter.format(3), first.request(edit_path))
    updated = first.request('/reports/update', update_fields | {
        'call_attempts': '2', 'package_name': 'Évolué', 'customer_feedback': 'Retour synthétique',
        'satisfaction_level': '4',
    })
    assert 'Rapport mis à jour' in updated
    assert re.search(counter.format(2), first.request(edit_path))
    assert 'Retour synthétique' in admin.request(client_path)
    dashboard = admin.request('/dashboard?campaign=Relance')
    assert 'Tâches terminées' in dashboard and '4,00' in dashboard and re.search(r'33\s*%', dashboard)
    workbook = first.request('/reports/export?campaign=Relance&agent_user_id=3')
    with zipfile.ZipFile(io.BytesIO(workbook)) as file:
        assert b'CLIENT-001' in file.read('xl/sharedStrings.xml')
    print('OK — annulation sur erreur SQL, rapport et clôture, historique, statistiques et export XLSX')

    again = upload('followup.xlsx')
    assert '1 ligne(s) importée(s)' in again
    assert task(first.request('/work-items'), 'CLIENT-001') != id1
    conflict = upload('followup.xlsx', agent='3')
    assert 'Confirmez la réaffectation' in conflict
    transfer = admin.post('/work-items/transfer', '/work-items', item_ids=[id2], assigned_user_id='3')
    assert '1 tâche(s) réaffectée(s)' in transfer
    assert 'CLIENT-002' not in first.request('/work-items')
    first.request('/customers/show?customer_id=CLIENT-002', status=404)
    new_id = task(second.request('/work-items'), 'CLIENT-002')
    assert new_id != id2
    history = admin.request('/customers/show?customer_id=CLIENT-002')
    assert 'Réaffectation' in history and 'Premier agent' in history and 'Second agent' in history
    assert 'Retour synthétique' in admin.request(client_path)
    assert 'Adresse actualisée' in first.request(client_path) and 'Adresse du suivi' in admin.request(client_path)
    print('OK — suivi après rapport, conflit explicite, réaffectation et conservation des rapports')

    filtered = '/customers?customer_id=BULK-'
    assert 'Suivante' in admin.request(filtered)
    assert 'Précédente' in admin.request(filtered + '&page=2')
    result = admin.post('/customers/assign?customer_id=BULK-', filtered, all_results='1',
                        result_count='51', assigned_user_id='3', target_campaign='Relance')
    assert '51 nouvelle(s)' in result and 'Suivante' in second.request('/work-items?customer_id=BULK-')
    print('OK — tous les résultats filtrés, pagination et affectation sur plusieurs pages')

    change = admin.post('/users/update', '/users/edit?id=2', user_id='2',
                        full_name='Premier agent', email=' SECOND@EXAMPLE.TEST ', role='agent', is_active='1')
    assert 'est déjà utilisée' in change
    updated = admin.post('/users/update', '/users/edit?id=2', user_id='2',
                         full_name='Premier agent', email=' NEW-FIRST@EXAMPLE.TEST ', role='agent', is_active='1')
    assert 'new-first@example.test' in updated
    Client(base).login('NEW-FIRST@EXAMPLE.TEST')
    print('OK — modification et recherche d’e-mail normalisées')


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('base_url')
    parser.add_argument('fixtures', type=Path)
    options = parser.parse_args()
    run(options.base_url, options.fixtures)
