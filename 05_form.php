<?php
// エラーメッセージ初期化
$err_msg = '';
$result = '';

// フォーム送信後の処理
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 入力値を取得
    $num1 = $_POST['num1'] ?? '';
    $num2 = $_POST['num2'] ?? '';
    $num3 = $_POST['num3'] ?? '';
    $errMessage = '';

    // --- バリデーション ---
    if ($num1 === '' || !is_numeric($num1) ||
        $num2 === '' || !is_numeric($num2) ||
        $num3 === '' || !is_numeric($num3)) {
        $err_msg ='全ての数字を入力してください';
        $result = '';
    } else {
        // --- 合計計算 ---
        $sum = $num1 + $num2 + $num3;
        $result = '合計値は' . htmlspecialchars($sum, ENT_QUOTES, 'UTF-8') . " です。";
        $err_msg = '';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>合計計算フォーム</title>
</head>
<body>
    <h1>数字を入力してください</h1>

    <!-- エラー表示（上部にまとめて出す） -->
    <?php if (!empty($err_msg)): ?>
    <?php endif; ?>
    <?php if (!empty($err_msg)): ?>
                <ul>
                    <li><?= $err_msg ?></li>
                </ul>
            <?php endif; ?>

    <form method="post">
        <label>1つめの数字<br>
            <input type="number" name="num1" value="<?= isset($_POST['num1']) ? htmlspecialchars($_POST['num1'], ENT_QUOTES, 'UTF-8') : '' ?>">
        </label><br>
        <label>2つめの数字<br>
            <input type="number" name="num2" value="<?= isset($_POST['num2']) ? htmlspecialchars($_POST['num2'], ENT_QUOTES, 'UTF-8') : '' ?>">
        </label><br>
        <label>3つめの数字<br>
            <input type="number" name="num3" value="<?= isset($_POST['num3']) ? htmlspecialchars($_POST['num3'], ENT_QUOTES, 'UTF-8') : '' ?>">
        </label><br>
        <input type="submit" value= "送信"</input>
    </form>

    <!-- 合計結果表示 -->
    
        <div class="result"><?= $result ?></div>
    
</body>
</html>
