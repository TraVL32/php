<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';

$hour = (int) getdate()['hours'];
if ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}
$id = is_string($_GET['id'] ?? null) ? strtolower(strip_tags(trim($_GET['id']))) : '';
[$title, $heading, $view] = match ($id) {
	'about' => ['О сайте', 'О нашем сайте', 'about.inc.php'],
	'contact' => ['Контакты', 'Обратная связь', 'contact.inc.php'],
	'table' => ['Таблица умножения', 'Таблица умножения', 'table.inc.php'],
	'calc' => ['Онлайн-калькулятор', 'Калькулятор', 'calculator.inc.php'],
	default => ['Сайт нашей школы', "$welcome, Гость!", 'index.inc.php'],
};
$formAction = 'index.php?id=' . $id;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $title ?></title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<?php require __DIR__ . '/inc/top.inc.php'; ?>
	</header>

	<nav>
		<?php require __DIR__ . '/inc/menu.inc.php'; ?>
	</nav>
	<main>
		<h1><?= $heading ?></h1>
		<?php require __DIR__ . '/inc/' . $view; ?>
	</main>
	<footer>
		<?php require __DIR__ . '/inc/bottom.inc.php'; ?>
	</footer>
</body>
</html>
