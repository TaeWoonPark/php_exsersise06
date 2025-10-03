<?php

// 変数を用意
$msg = '';

// フォームが送信されたら
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['age'])) {
// <xxs>対策して変数に代入</xxs>
$age = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$msg = "私の年齢は{$age}歳です。";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>フォームの練習</title>
</head>

<body>
    <h1>POSTメソッド</h1>
    <form action="" method="post">
        <div>
            <label for="">年齢</label>
            <br>
            <input type="text" name="age">
        </div>
        <div>
            <input type="submit" value="送信">
        </div>

    </form>
    <!--送信後だけ表示する-->
    <?php if (!empty($msg)): ?>
        <p><?php echo $msg ?></p>
    <?php endif; ?>
</body>

</html>
