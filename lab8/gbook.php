<?php
declare(strict_types=1);

$config = __DIR__ . '/config.php';
if (!is_file($config) || !extension_loaded('mysqli') || !extension_loaded('mbstring')) {
	http_response_code(503);
	exit('Для гостевой книги нужны config.php и расширения PHP mysqli и mbstring.');
}
require_once $config;

session_start();
$_SESSION['gbook_token'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['gbook_token'];
session_write_close();

$name = '';
$email = '';
$message = '';
$error = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
	$db = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
	mysqli_set_charset($db, DB_CHARSET);

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = trim((string) filter_input(INPUT_POST, 'name'));
		$email = trim((string) filter_input(INPUT_POST, 'email'));
		$message = trim((string) filter_input(INPUT_POST, 'msg'));
		$submittedToken = filter_input(INPUT_POST, 'token');

		if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
			$error = 'Форма устарела. Обновите страницу и попробуйте ещё раз.';
		} elseif ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
			$error = 'Введите имя длиной от 1 до 100 символов.';
		} elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = 'Введите корректный адрес электронной почты.';
		} elseif ($message === '' || strlen($message) > 65535) {
			$error = 'Введите сообщение размером до 65 535 байт.';
		} else {
			$sqlName = mysqli_real_escape_string($db, $name);
			$sqlEmail = mysqli_real_escape_string($db, $email);
			$sqlMessage = mysqli_real_escape_string($db, $message);
			mysqli_query($db, "INSERT INTO msgs (name, email, msg) VALUES ('$sqlName', '$sqlEmail', '$sqlMessage')");

			header('Location: gbook.php', true, 303);
			exit;
		}
		http_response_code(422);
	}

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
		$id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		$submittedToken = filter_input(INPUT_GET, 'token');

		if (!is_int($id) || !is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
			http_response_code(400);
			$error = 'Некорректный запрос на удаление записи.';
		} else {
			$stmt = $db->prepare('DELETE FROM msgs WHERE id = ?');
			$stmt->bind_param('i', $id);
			$stmt->execute();

			header('Location: gbook.php', true, 303);
			exit;
		}
	}

	$messages = mysqli_query($db, 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC');
	mysqli_close($db);
} catch (mysqli_sql_exception) {
	http_response_code(503);
	exit('База данных недоступна. Проверьте подключение и наличие таблицы msgs.');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>
	<a href="index.html">← К лабораторной</a>
	<h1>Гостевая книга</h1>

	<?php if ($error !== ''): ?>
		<p role="alert"><?= htmlspecialchars($error) ?></p>
	<?php endif; ?>

	<form action="gbook.php" method="post">
		<input type="hidden" name="token" value="<?= $token ?>">
		<p>
			<label for="name">Ваше имя</label><br>
			<input id="name" name="name" type="text" maxlength="100" value="<?= htmlspecialchars($name) ?>" required>
		</p>
		<p>
			<label for="email">Ваш e-mail</label><br>
			<input id="email" name="email" type="email" maxlength="100" value="<?= htmlspecialchars($email) ?>" required>
		</p>
		<p>
			<label for="msg">Сообщение</label><br>
			<textarea id="msg" name="msg" cols="50" rows="5" required><?= htmlspecialchars($message) ?></textarea>
		</p>
		<button type="submit">Добавить!</button>
	</form>

	<h2>Сообщения</h2>
	<p>Всего записей: <?= mysqli_num_rows($messages) ?></p>
	<?php while ($entry = mysqli_fetch_assoc($messages)): ?>
		<article>
			<h3><?= htmlspecialchars($entry['name']) ?></h3>
			<p><?= htmlspecialchars($entry['email']) ?></p>
			<p><?= nl2br(htmlspecialchars($entry['msg'])) ?></p>
			<a href="gbook.php?delete=<?= (int) $entry['id'] ?>&amp;token=<?= $token ?>"
				onclick="return confirm('Удалить эту запись?')">Удалить</a>
		</article>
	<?php endwhile; ?>
</body>
</html>
