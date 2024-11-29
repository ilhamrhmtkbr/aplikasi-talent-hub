<?php
$path = $_SERVER['PATH_INFO'] ?? '/';
$roleName = $data['roleName'] ?? false;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="core.css?v=<?= time() ?>" />
    <?php if (preg_match("[/login]", $path) || str_contains("/register", $path)) : ?>
        <link rel="stylesheet" href="/assets/css/User/_form.css?v=<?= time() ?>" />
    <?php endif ?>
    <?php if ($roleName) : ?>
        <link rel="stylesheet" href="/assets/css/User/_sidebar-menu.css?v=<?= time() ?>" />
    <?php endif ?>
    <?php if (isset($data['needForm']) && $data['needForm']) : ?>
        <link rel="stylesheet" href="/assets/css/_gen-form-for-action-on-all-user.css?v=<?= time() ?>" />
    <?php endif ?>
    <title><?= $data['title'] ?></title>
</head>

<body>
    <header>
        <p>Talent Hub</p>
        <form action="/logout" method="post">
            <button type="submit">Logout</button>
        </form>
    </header>
    <main>
        <?php if ($roleName) {
            require_once __DIR__ . "/$roleName/SidebarMenu.php";
        } ?>