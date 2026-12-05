<?php
declare(strict_types=1);

$constants = get_defined_constants();
ksort($constants);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Константы PHP</title>
</head>
<body>
    <h1>Константы PHP</h1>
    <dl>
        <?php foreach ($constants as $name => $value): ?>
            <dt><code><?= htmlspecialchars($name) ?></code></dt>
            <dd><code><?= htmlspecialchars(var_export($value, true)) ?></code></dd>
        <?php endforeach; ?>
    </dl>
</body>
</html>
