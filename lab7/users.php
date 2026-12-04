<?php
declare(strict_types=1);

use App\Classes\SuperUser;
use App\Classes\User;

spl_autoload_register(static function (string $class): void {
	$prefix = 'App\\Classes\\';
	if (!str_starts_with($class, $prefix)) {
		return;
	}

	$name = substr($class, strlen($prefix));
	$file = __DIR__ . '/src/Classes/' . str_replace('\\', '/', $name) . '.php';
	if (is_file($file)) {
		require $file;
	}
});

$user1 = new User('Анна', 'anna', 'demo-anna');
$user2 = new User('Иван', 'ivan', 'demo-ivan');
$user3 = new User('Мария', 'maria', 'demo-maria');
$user = new SuperUser('Алексей', 'alex', 'demo-alex', 'Администратор');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Пользователи</title>
</head>
<body>
	<h1>Пользователи</h1>
	<?php
	$user1->showInfo();
	$user2->showInfo();
	$user3->showInfo();
	$user->showInfo();
	?>

	<h2>Удаление объектов</h2>
	<?php unset($user1, $user2, $user3, $user); ?>
</body>
</html>
