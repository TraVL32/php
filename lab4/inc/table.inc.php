<?php
declare(strict_types=1);

$sizeOptions = ['options' => ['min_range' => 1, 'max_range' => 100]];
$cols = filter_input(INPUT_POST, 'cols', FILTER_VALIDATE_INT, $sizeOptions) ?: 10;
$rows = filter_input(INPUT_POST, 'rows', FILTER_VALIDATE_INT, $sizeOptions) ?: 10;
$color = $_POST['color'] ?? '';
$color = is_string($color) && preg_match('/^#[a-f0-9]{6}$/iD', $color) ? $color : '#ffff00';
?>
<form action="<?= htmlspecialchars($formAction) ?>" method="post">
	<p>
		<label for="cols">Количество колонок</label><br>
		<input id="cols" name="cols" type="number" min="1" max="100" value="<?= $cols ?>" required>
	</p>
	<p>
		<label for="rows">Количество строк</label><br>
		<input id="rows" name="rows" type="number" min="1" max="100" value="<?= $rows ?>" required>
	</p>
	<p>
		<label for="color">Цвет</label><br>
		<input id="color" name="color" type="color" value="<?= $color ?>" list="listColors">
	</p>
	<datalist id="listColors">
		<option>#ff0000</option>
		<option>#00ff00</option>
		<option>#0000ff</option>
	</datalist>
	<button type="submit">Создать</button>
</form>
<br>
<?php getTable($cols, $rows, $color); ?>

