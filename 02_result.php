<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '私の名前は' . htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') . 'です。';
}
?>
<br>
<br>
<a href="javascript:history.back()">戻る</a>


