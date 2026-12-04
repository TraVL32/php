<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Пользователь с именем, логином и закрытым паролем.
 */
class User
{
	public function __construct(
		public string $name,
		public string $login,
		private string $password
	) {
	}

	public function showInfo(): void
	{
		printf(
			'<p>Имя: %s<br>Логин: %s</p>',
			htmlspecialchars($this->name),
			htmlspecialchars($this->login)
		);
	}

	public function __destruct()
	{
		printf('<p>Пользователь %s удален</p>', htmlspecialchars($this->login));
	}
}
