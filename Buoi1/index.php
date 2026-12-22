<?php
$name = $_GET['name'] ?? 'Nguyễn Đức';
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang = "vi">
    <head>
        <meta charset="utf-8">
        <title>Trang PHP đầu tiên</title>
        <body>
<h1>Xin chào, <?= $name ?>!</h1>
        </body>
    </head>
</html>