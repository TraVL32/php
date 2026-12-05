<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');
setlocale(LC_TIME, 'ru_RU.UTF-8');

$now = time();
$birthday = mktime(0, 0, 0, 3, 23, 2006);
$today = getdate($now);
$hour = $today['hours'];

if ($hour >= 6 && $hour < 12) {
    $welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
    $welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
    $welcome = 'Добрый вечер';
} else {
    $welcome = 'Доброй ночи';
}

$formatter = new IntlDateFormatter(
    'ru_RU.UTF-8',
    IntlDateFormatter::FULL,
    IntlDateFormatter::MEDIUM,
    date_default_timezone_get(),
    IntlDateFormatter::GREGORIAN,
    "'Сегодня' d MMMM yyyy 'года', EEEE HH:mm:ss"
);
$formattedDate = datefmt_format($formatter, $now);

$birthDate = getdate($birthday);
$month = $birthDate['mon'];
$day = $birthDate['mday'];
$year = $today['year'];
$isBirthday = $month === $today['mon'] && $day === $today['mday'];
$nextBirthday = mktime(0, 0, 0, $month, $day, $year);
if ($nextBirthday < $now && !$isBirthday) {
    $nextBirthday = mktime(0, 0, 0, $month, $day, $year + 1);
}

$remaining = $isBirthday ? 0 : $nextBirthday - $now;
$days = intdiv($remaining, 86400);
$hours = intdiv($remaining % 86400, 3600);
$minutes = intdiv($remaining % 3600, 60);
$seconds = $remaining % 60;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Использование функций даты и времени</title>
</head>
<body>
    <h1>Использование функций даты и времени</h1>
    <p><?= $welcome ?></p>
    <p><?= htmlspecialchars($formattedDate ?: '') ?></p>
    <p>До моего дня рождения осталось <?= $days ?> дн. <?= $hours ?> ч. <?= $minutes ?> мин. <?= $seconds ?> сек.</p>
</body>
</html>
