<?php

function renderChart(array $rows): void
{
    $max = 0;
    foreach ($rows as $row) {
        $max = max($max, (int) $row['total']);
    }

    echo '<div class="chart">';
    foreach ($rows as $row) {
        $width = $max > 0 ? max(8, ((int) $row['total'] / $max) * 100) : 0;
        echo '<div class="bar-row">';
        echo '<div>' . e((string) ($row['label'] ?: 'Non renseigne')) . '</div>';
        echo '<div style="background:#edf2f4;border-radius:999px"><div class="bar" style="width:' . $width . '%"></div></div>';
        echo '<div>' . e((string) $row['total']) . '</div>';
        echo '</div>';
    }
    echo '</div>';
}
