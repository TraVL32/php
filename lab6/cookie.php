<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');

$previousVisits = filter_var($_COOKIE['visits'] ?? null, FILTER_VALIDATE_INT, [
	'options' => ['min_range' => 1, 'max_range' => PHP_INT_MAX - 1],
]);
$lastVisit = $_COOKIE['last_visit'] ?? '';
$lastVisit = is_string($lastVisit) ? trim($lastVisit) : '';

$visits = ($previousVisits === false ? 0 : $previousVisits) + 1;
$now = date('d-m-Y H:i:s');
$expires = time() + 86400;

setcookie('visits', (string) $visits, $expires);
setcookie('last_visit', $now, $expires);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>
	<h1>Последний визит</h1>
	<?php if ($previousVisits === false): ?>
		<p>Добро пожаловать!</p>
	<?php else: ?>
		<p>Вы зашли на страницу <?= $visits ?> раз</p>
		<?php if ($lastVisit !== ''): ?>
			<p>Последнее посещение: <?= htmlspecialchars($lastVisit, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
		<?php endif; ?>
	<?php endif; ?>
</body>
</html>
