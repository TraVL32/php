<?php

const SITE_NAME = 'Мой сайт';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы</title>
</head>
<body>
	<h1>Константы</h1>
	<?php if (defined('SITE_NAME')): ?>
		SITE_NAME = <?= SITE_NAME ?><br>
	<?php endif; ?>
	Версия PHP: <?= PHP_VERSION ?><br>
	Директория скрипта: <?= htmlspecialchars(__DIR__) ?><br>
</body>
</html>
