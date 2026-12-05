<?php
declare(strict_types=1);

$extensions = get_loaded_extensions();
sort($extensions, SORT_NATURAL | SORT_FLAG_CASE);
$total = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Функции загруженных модулей PHP</title>
</head>
<body>
    <h1>Функции загруженных модулей PHP</h1>
    <?php foreach ($extensions as $extension): ?>
        <?php
        $functions = get_extension_funcs($extension) ?: [];
        sort($functions, SORT_NATURAL | SORT_FLAG_CASE);
        $total += count($functions);
        ?>
        <h2><?= htmlspecialchars($extension) ?></h2>
        <?php if ($functions === []): ?>
            <p>Нет функций.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($functions as $function): ?>
                    <li><code><?= htmlspecialchars($function) ?></code></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endforeach; ?>
    <p>Всего функций: <?= $total ?></p>
</body>
</html>
