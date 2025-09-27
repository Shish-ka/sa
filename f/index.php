<?php
error_reporting(E_ALL);
ini_set('display_errors', 'on');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" enctype="multipart/form-data">
        <input type="file" name="file">
        <button type="submit">Send</button>
    </form>
    <?php
    if(isset($_FILES['file'])) {
        // $text = htmlentities($_GET['text']);
        // $text = htmlspecialchars($_GET['text']);
        // $text = strip_tags($_GET['text']);
        // echo $text;
        $file = $_FILES['file'];
        // var_dump($text);
        move_uploaded_file($_FILES['file'], $file);
    };
    ?>
    <a href="/">Back</a>
</body>
</html>