<?php
$logFile = __DIR__ . '/../log/' . PATH_LOG;
if (!is_file($logFile)) {
    echo '<p>Журнал пока пуст.</p>';
} else {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) {
        echo '<p>Журнал пока пуст.</p>';
    } else {
        echo '<ul class="visit-log">';
        foreach ($lines as $line) {
            $parts = explode('|', $line, 3);
            if (count($parts) !== 3 || !ctype_digit($parts[0])) continue;
            $when = date('d-m-Y H:i:s', (int) $parts[0]);
            $page = htmlspecialchars($parts[1], ENT_QUOTES, 'UTF-8');
            $ref = htmlspecialchars($parts[2], ENT_QUOTES, 'UTF-8');
            echo '<li>' . $when . ' — ' . $page . ' → ' . $ref . '</li>';
        }
        echo '</ul>';
    }
}
