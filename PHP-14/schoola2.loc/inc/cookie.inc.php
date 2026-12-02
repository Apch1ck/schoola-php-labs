<?php
date_default_timezone_set('Asia/Qyzylorda');
$visitCounter = 0;
if (isset($_COOKIE['visitCounter']) && is_string($_COOKIE['visitCounter'])
    && ctype_digit($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}
$isFirstVisit = $visitCounter === 0;

$lastVisit = '';
$lastVisitTimestamp = null;
if (isset($_COOKIE['lastVisit']) && is_string($_COOKIE['lastVisit'])
    && ctype_digit($_COOKIE['lastVisit'])) {
    $candidate = (int) $_COOKIE['lastVisit'];
    if ($candidate > 0 && $candidate <= time()) {
        $lastVisitTimestamp = $candidate;
        $lastVisit = date('d-m-Y H:i:s', $candidate);
    }
}

// Cookie записываются один раз в календарный день.
$isNewDay = $lastVisitTimestamp === null
    || date('d-m-Y', $lastVisitTimestamp) !== date('d-m-Y');
if ($isNewDay) {
    $visitCounter++;
    $expires = time() + 365 * 24 * 60 * 60;
    setcookie('visitCounter', (string) $visitCounter, [
        'expires' => $expires, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'
    ]);
    setcookie('lastVisit', (string) time(), [
        'expires' => $expires, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'
    ]);
}
