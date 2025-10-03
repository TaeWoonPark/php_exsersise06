<?php
// パラメータが揃っているかチェック
if (isset($_GET['num1']) && isset($_GET['num2']) && isset($_GET['operator'])) {
    $num1 = (float)$_GET['num1'];
    $num2 = (float)$_GET['num2'];
    $operator = $_GET['operator'];
    $result = "";

    switch ($operator) {
        case 'addition':
            $result = $num1 + $num2;
            echo "{$num1} + {$num2} = {$result}";
            break;

        case 'subtraction':
            $result = $num1 - $num2;
            echo "{$num1} - {$num2} = {$result}";
            break;

        case 'multiplication':
            $result = $num1 * $num2;
            echo "{$num1} × {$num2} = {$result}";
            break;

        case 'division':
            if ($num2 == 0) {
                echo "0で割ることはできません";
            } else {
                $result = $num1 / $num2;
                echo "{$num1} ÷ {$num2} = {$result}";
            }
            break;

        default:
            echo "正しい演算子を指定して下さい";
            break;
    }
} else {
    echo "num1, num2, operator をURLに指定してください";
}
