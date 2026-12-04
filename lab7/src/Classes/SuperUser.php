<?php
declare(strict_types=1);

namespace App\Classes;

class SuperUser extends User
{
	public function __construct(
		string $name,
		string $login,
		string $password,
		public string $role
	) {
		parent::__construct($name, $login, $password);
	}

	public function showInfo(): void
	{
		parent::showInfo();
		printf('<p>Роль: %s</p>', htmlspecialchars($this->role));
	}
}
