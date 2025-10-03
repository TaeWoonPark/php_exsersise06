<?php

// 変数を用意
$msg = '';
$err_msg = '';

// フォームが送信されたら
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['age'])) {
        // <xxs>対策して変数に代入</xxs>
        $age = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
        $msg = "私の年齢は{$age}歳です。";
    }
    if (empty($msg)) {
        $err_msg = '年齢を入力してください';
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
<?php if (!empty($err_msg)): ?>
                <ul>
                    <li><?= $err_msg ?></li>
                </ul>
            <?php endif; ?>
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

        <p><?php echo $msg ?></p>
</body>

</html>
