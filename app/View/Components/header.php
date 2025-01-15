<?php

use ilhamrhmtkbr\App\Helper\UrlHelper;

require_once __DIR__ . '/../../../config/app.php';

$path = UrlHelper::getPathInfo() ?? '/';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/core.css?v=<?= time() ?>" />
    <?php if (preg_match("[/user/login]", $path) || str_contains("/user/register", $path)) : ?>
        <link rel="stylesheet" href="/assets/css/User/_form.css?v=<?= time() ?>" />
    <?php endif ?>
    <?php if ($isNeedCssFileForDefaultForm) : ?>
        <link rel="stylesheet" href="/assets/css/_cssForDefaultForm.css?v=<?= time() ?>" />
    <?php endif ?>
    <?php if ($isNeedCssJsFileForFilterData) : ?>
        <link rel="stylesheet" href="/assets/css/_cssForFilterData.css?v=<?= time() ?>" />
    <?php endif ?>
    <?php if ($cssFile) : ?>
        <link rel="stylesheet" href="/assets/css/<?= $cssFile ?>.css?v=<?= time() ?>" />
    <?php endif ?>
    <title><?= $pageTitle ?></title>
</head>

<body>
    <header>
        <a href="/"><?= getAppConfig('name') ?></a>
        <svg class="svg-m" style="cursor: pointer;" id="toggle-theme">
            <use xlink:href='/assets/svg/common.svg?v=<?= time() ?>#dark'></use>
        </svg>

        <form action="/user/logout" method="post">
            <button type="submit" class="button-clear-style">
                <svg class="svg-m" style="fill: var(--red-color);">
                    <use xlink:href='/assets/svg/common.svg?v=<?= time() ?>#logout'></use>
                </svg>
            </button>
        </form>
    </header>
    <main>
        <?php if (isset($roleName)) {
            require_once __DIR__ . "/$roleName/SidebarMenu.php";
        } ?>