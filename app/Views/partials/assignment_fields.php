<div>
    <label>Agent destinataire
        <select name="assigned_user_id" required>
            <option value="">Choisir un agent</option>
            <?php foreach ($agents as $agent): ?>
                <?php if ($agent['is_active']): ?>
                    <option value="<?= (int) $agent['id'] ?>"><?= e($agent['full_name']) ?></option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    </label>
</div>
