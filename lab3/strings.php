<?php
declare(strict_types=1);

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/**
 * Проверяет длину пароля и наличие заглавной, строчной латинской буквы и цифры.
 *
 * @param string $password Пароль для проверки.
 * @return bool Соответствует ли пароль требованиям.
 */
function isStrongPassword(string $password): bool
{
    return mb_strlen($password, 'UTF-8') >= 8
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}

$login = strtolower(trim($login));
$firstLetter = mb_substr($name, 0, 1, 'UTF-8');
$name = mb_strtoupper($firstLetter, 'UTF-8') . mb_substr($name, 1, null, 'UTF-8');
$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Использование функций обработки строк</title>
</head>
<body>
    <p>Логин: <?= htmlspecialchars($login) ?></p>
    <p>Пароль: <?= isStrongPassword($password) ? 'соответствует требованиям' : 'не соответствует требованиям' ?></p>
    <p>Имя: <?= htmlspecialchars($name) ?></p>
    <p>E-mail: <?= htmlspecialchars($email) ?> — <?= $validEmail ? 'корректный' : 'некорректный' ?></p>
    <p>Код: <code><?= htmlspecialchars($code) ?></code></p>
</body>
</html>
