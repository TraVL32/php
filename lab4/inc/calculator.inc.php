<?php
declare(strict_types=1);

/**
 * Выполняет арифметическую операцию над двумя числами.
 *
 * @param float $a Первое число
 * @param float $b Второе число
 * @param string $operator Оператор: +, -, * или /
 * @return float|string Результат или текст ошибки
 */
function calculate(float $a, float $b, string $operator): float|string
{
	return match ($operator) {
		'+' => $a + $b,
		'-' => $a - $b,
		'*' => $a * $b,
		'/' => $b === 0.0 ? 'Делить на ноль нельзя' : $a / $b,
		default => 'Неизвестный оператор',
	};
}

$result = null;
$num1 = '';
$num2 = '';
$operator = '+';
$operators = ['+', '-', '*', '/'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
	$num1 = filter_input(INPUT_POST, 'num1');
	$num2 = filter_input(INPUT_POST, 'num2');
	$num1 = is_string($num1) ? trim($num1) : '';
	$num2 = is_string($num2) ? trim($num2) : '';
	$operator = filter_input(INPUT_POST, 'operator') ?? '+';

	$a = filter_var(str_replace(',', '.', $num1), FILTER_VALIDATE_FLOAT);
	$b = filter_var(str_replace(',', '.', $num2), FILTER_VALIDATE_FLOAT);

	if ($a === false || $b === false) {
		$result = 'Введите корректные числа';
	} else {
		$result = calculate($a, $b, is_string($operator) ? $operator : '');
	}
}
?>
<?php if ($result !== null): ?>
	<p>Результат: <strong><?= htmlspecialchars((string) $result) ?></strong></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($formAction) ?>" method="post">
	<p>
		<label for="num1">Число 1</label><br>
		<input type="text" name="num1" id="num1" value="<?= htmlspecialchars($num1) ?>" required>
	</p>
	<p>
		<label for="operator">Оператор</label><br>
		<select name="operator" id="operator">
			<?php foreach ($operators as $choice): ?>
				<option value="<?= $choice ?>"<?= $operator === $choice ? ' selected' : '' ?>><?= $choice ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="num2">Число 2</label><br>
		<input type="text" name="num2" id="num2" value="<?= htmlspecialchars($num2) ?>" required>
	</p>
	<button type="submit">Считать!</button>
</form>
