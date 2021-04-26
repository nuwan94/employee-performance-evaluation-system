<?php
date_default_timezone_set('Asia/Kolkata');

$date_utils_imported = true;

function getYearsAndMonth($dob)
{
    $d1 = new DateTime($dob);
    $d2 = new DateTime("now");
    $age = $d2->diff($d1);
    $years = sprintf('%02d', $age->y);
    $months = sprintf('%02d', $age->m);

    if ($years == 0) {
        return $months . ' months';
    }
    return $years . ' years ' . $months . ' months';;
}


function greeting_msg()
{
    $hour = date('H');
    if ($hour >= 21 || $hour <= 2) {
        $greeting = "🌙 Good Night !";
    } elseif ($hour >= 18) {
        $greeting = "🌕 Good Evening !";
    } elseif ($hour >= 12) {
        $greeting = "⛅ Good Afternoon !";
    } elseif ($hour < 12) {
        $greeting = "🌞 Good Morning !";
    }
    return $greeting;
}

function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $timePeriodNames = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );

    foreach ($timePeriodNames as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($timePeriodNames[$k]);
        }
    }

    if (!$full) $timePeriodNames = array_slice($timePeriodNames, 0, 1);
    return $timePeriodNames ? implode(', ', $timePeriodNames) . ' ago' : 'Just now';
}
