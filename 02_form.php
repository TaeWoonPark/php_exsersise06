<?php

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = $_POST['message'];

    if (!empty($msg)) {
        $msg = "私の名前は{message}です。";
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
    
    <form action="02_result.php" method="post">
        <div>
            <label ="">名前</label>
            <input type="text" name="message">
            <br>
            <input type="submit" value="送信">

        </div>
    </form>
    <p><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
</body>

</html>
