<?php
if (isset($_SERVER['PATH_INFO'])) {
    $path = $_SERVER['PATH_INFO'];
} else {
    $path = '/';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="core.css?v=<?= time() ?>" />
    <?php if (preg_match("[/login]", $path) || str_contains("/register", $path)) : ?>
        <link rel="stylesheet" href="assets/css/User/_form.css?v=<?= time() ?>" />
    <?php endif ?>
    <title><?= $data['title'] ?></title>
</head>

<body>
    <div class="super-container">
        <header>
            <p>Talent Hub</p>
        </header>
        <main>