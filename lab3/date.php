<?php
declare(strict_types=1);


$timezone = new DateTimeZone('Europe/Moscow');
$now = new DateTimeImmutable('now', $timezone);
$birthDate = new DateTimeImmutable('2006-03-23', $timezone);
$birthday = $birthDate->setDate(
	(int) $now->format('Y'),
	(int) $birthDate->format('m'),
	(int) $birthDate->format('d')
);
$isBirthday = $now->format('m-d') === $birthDate->format('m-d');
if ($birthday < $now && !$isBirthday) {
	$birthday = $birthday->modify('+1 year');
}
$hour = (int) $now->format('G');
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
<?php

if ($hour >= 0 && $hour < 6) {
	$welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}

echo $welcome . '<br>';

$formatter = new IntlDateFormatter(
	'ru_RU.UTF-8',
	IntlDateFormatter::FULL,
	IntlDateFormatter::MEDIUM,
	'Europe/Moscow',
	IntlDateFormatter::GREGORIAN,
	"Сегодня d MMMM yyyy года, EEEE HH:mm:ss"
);
echo $formatter->format($now) . '<br>';

if ($isBirthday) {
	echo 'Сегодня мой день рождения!';
} else {
	$remaining = $now->diff($birthday);
	echo $remaining->format('До моего дня рождения осталось %a дн. %h ч. %i мин. %s сек.');
}
?>
</body>
</html>
