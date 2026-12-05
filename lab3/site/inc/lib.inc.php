<?php
declare(strict_types=1);

/**
 * Выводит таблицу умножения с заголовками строк и столбцов.
 *
 * @param int $cols Количество столбцов.
 * @param int $rows Количество строк.
 * @return void
 */
function getTable(int $cols, int $rows): void
{
    echo '<table><tbody>';
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';
        for ($col = 1; $col <= $cols; $col++) {
            $product = $row * $col;
            if ($row === 1 || $col === 1) {
                $scope = $row === 1 ? 'col' : 'row';
                echo '<th scope="' . $scope . '">' . $product . '</th>';
            } else {
                echo '<td>' . $product . '</td>';
            }
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}

/**
 * Выводит список ссылок для навигации по сайту.
 *
 * @param list<array{link: string, href: string}> $menu Пункты меню.
 * @return void
 */
function getMenu(array $menu): void
{
    echo '<ul>';
    foreach ($menu as $item) {
        $href = htmlspecialchars($item['href']);
        $label = htmlspecialchars($item['link']);
        echo '<li><a href="' . $href . '">' . $label . '</a></li>';
    }
    echo '</ul>';
}
