<?php
header('Content-Type: text/html; charset=UTF-8');

function show_table($title, $rows)
{
    echo '<h2>' . $title . '</h2>';
    echo '<table>';
    foreach ($rows as $name => $value) {
        echo '<tr><td>' . htmlspecialchars((string) $name) . '</td><td>' . $value . '</td></tr>';
    }
    echo '</table>';
}

function test_it($text)
{
    $text = str_replace("\r\n", "\n", $text);

    $lower = preg_match_all('/\p{Ll}/u', $text);
    $upper = preg_match_all('/\p{Lu}/u', $text);

    $info = array(
        'Количество символов (с пробелами)' => mb_strlen($text),
        'Количество букв' => $lower + $upper,
        'Строчных букв' => $lower,
        'Заглавных букв' => $upper,
        'Знаков препинания' => preg_match_all('/\p{P}/u', $text),
        'Цифр' => preg_match_all('/\p{Nd}/u', $text),
    );

    preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text), $found);
    $words = array_count_values($found[0]);
    ksort($words, SORT_STRING);

    $info['Слов'] = count($found[0]);
    show_table('Информация о тексте', $info);

    $symbs = array_count_values(mb_str_split(mb_strtolower($text)));
    ksort($symbs, SORT_STRING);

    $symb_rows = array();
    foreach ($symbs as $symb => $amount) {
        $symb = (string) $symb;
        if ($symb == ' ') {
            $symb = '[пробел]';
        } elseif ($symb == "\n") {
            $symb = '[перенос строки]';
        } elseif ($symb == "\t") {
            $symb = '[табуляция]';
        }
        $symb_rows[$symb] = $amount;
    }
    show_table('Вхождения символов', $symb_rows);

    show_table('Слова в тексте', $words);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Результат анализа</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Результат анализа</h1>
        <?php
        if (isset($_POST['data']) && trim($_POST['data']) !== '') {
            echo '<div class="src_text">' . htmlspecialchars($_POST['data']) . '</div>';
            test_it($_POST['data']);
        } else {
            echo '<div class="src_error">Нет текста для анализа</div>';
        }
        ?>
        <a class="back" href="index.html">Другой анализ</a>
    </div>
</body>
</html>
