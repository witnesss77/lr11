<?php
date_default_timezone_set('Europe/Moscow');

$layoutNames = [
    'TABLE' => 'Табличная верстка',
    'DIV' => 'Блочная верстка',
];
$numbers = range(2, 9);
$requestedLayout = $_GET['html_type'] ?? null;
$requestedContent = $_GET['content'] ?? null;

$selectedLayout = in_array($requestedLayout, ['TABLE', 'DIV'], true) ? $requestedLayout : null;
$selectedNumber = in_array($requestedContent, array_map('strval', $numbers), true)
    ? (int) $requestedContent
    : null;

$layout = $selectedLayout ?? 'TABLE';
$columns = $selectedNumber === null ? $numbers : [$selectedNumber];
$tableName = $selectedNumber === null
    ? 'Полная таблица умножения'
    : 'Таблица умножения на ' . $selectedNumber;
$timestamp = time();

function pageUrl($layout, $number)
{
    $query = http_build_query(['html_type' => $layout, 'content' => $number]);
    return $query === '' ? '?' : '?' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
}

function numberLink($number)
{
    if ($number < 2 || $number > 9) {
        return (string) $number;
    }

    return '<a href="' . pageUrl(null, $number) . '">' . $number . '</a>';
}

function outColumn($number)
{
    for ($factor = 2; $factor <= 9; $factor++) {
        echo '<div>', numberLink($number), ' × ', numberLink($factor),
            ' = ', numberLink($number * $factor), '</div>';
    }
}

function outTableForm($columns, $class)
{
    echo '<table class="', $class, '"><tbody><tr>';
    foreach ($columns as $number) {
        echo '<td class="column">';
        outColumn($number);
        echo '</td>';
    }
    echo '</tr></tbody></table>';
}

function outDivForm($columns, $class)
{
    echo '<div class="', $class, ' block-grid">';
    foreach ($columns as $number) {
        echo '<div class="column">';
        outColumn($number);
        echo '</div>';
    }
    echo '</div>';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Таблица умножения</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font: 16px/1.5 system-ui, sans-serif;
            color: #202a35;
            background: #f4f6f8;
        }

        .page {
            max-width: 76rem;
            margin: 0 auto;
            padding: 1.25rem;
        }

        .layout-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        a { color: #174e91; }

        nav a {
            display: block;
            padding: 0.375rem 0.75rem;
            border: 1px solid #cbd4df;
            background: #fff;
            text-decoration: none;
        }

        nav a:hover { background: #e9f1fb; }

        nav a[aria-current="true"] {
            border-color: #174e91;
            background: #174e91;
            color: #fff;
        }

        .content {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            align-items: start;
            gap: 1rem;
        }

        .content-menu {
            display: grid;
            gap: 0.25rem;
            text-align: center;
        }

        main { overflow-x: auto; }

        .multiplication {
            width: 100%;
            min-width: 48rem;
            border-collapse: collapse;
            table-layout: fixed;
            background: #fff;
        }

        .block-grid:not(.single) {
            display: grid;
            grid-template-columns: repeat(8, minmax(0, 1fr));
            gap: 0.65rem;
            min-width: 48rem;
            padding: 0.35rem;
        }

        .block-grid.single {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.65rem;
            min-width: 0;
            padding: 0.35rem;
        }

        .multiplication.single {
            width: 12rem;
            min-width: 0;
            grid-template-columns: 1fr;
            font-size: 1.5rem;
        }

        .column {
            padding: 0.75rem 0.375rem;
            border: 1px solid #cbd4df;
            border-right: 0;
            text-align: center;
            vertical-align: top;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .column:last-child { border-right: 1px solid #cbd4df; }

        /* В блочном режиме каждая колонка выглядит отдельной карточкой. */
        .block-grid .column {
            border: 1px solid #b9c9dc;
            border-radius: 0.5rem;
            background: #fff;
            box-shadow: 0 2px 6px rgb(32 42 53 / 8%);
        }

        .column div { line-height: 1.75; }

        /* В табличном режиме строки и колонки разделены общей сеткой. */
        table.multiplication .column {
            border: 1px solid #aebdce;
        }

        table.multiplication .column div {
            padding: 0.3rem 0;
            border-bottom: 1px solid #e1e6ed;
        }

        table.multiplication .column div:last-child {
            border-bottom: 0;
        }

        footer {
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid #cbd4df;
        }
    </style>
</head>
<body>
<div class="page">
    <header>
        <nav class="layout-menu" aria-label="Тип верстки">
            <?php foreach ($layoutNames as $type => $name): ?>
                <a href="<?= pageUrl($type, $selectedNumber) ?>"<?= $selectedLayout === $type ? ' aria-current="true"' : '' ?>><?= $name ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <div class="content">
        <nav class="content-menu" aria-label="Содержание таблицы умножения">
            <a href="<?= pageUrl($selectedLayout, null) ?>"<?= $selectedNumber === null ? ' aria-current="true"' : '' ?>>Всё</a>
            <?php foreach ($numbers as $number): ?>
                <a href="<?= pageUrl($selectedLayout, $number) ?>"<?= $selectedNumber === $number ? ' aria-current="true"' : '' ?>><?= $number ?></a>
            <?php endforeach; ?>
        </nav>

        <main aria-label="<?= $tableName ?>">
            <?php
            $tableClass = $selectedNumber === null ? 'multiplication' : 'multiplication single';
            if ($layout === 'DIV') {
                outDivForm($columns, $tableClass);
            } else {
                outTableForm($columns, $tableClass);
            }
            ?>
        </main>
    </div>

    <footer>
        <?= $layoutNames[$layout] ?>. <?= $tableName ?>.
        <time datetime="<?= date('c', $timestamp) ?>"><?= date('d.m.Y H:i:s', $timestamp) ?></time>
    </footer>
</div>
</body>
</html>
