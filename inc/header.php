<?php

require_once __DIR__ . '/functions.php';

$title = $title ?? '';
$prefix = $prefix ?? '';

$tokenLogout = login()
    ? Security::token('csrf_logout')
    : '';

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        <?= e($title) ?> | Explore Karawang
    </title>

    <?php
    $projectRoot = realpath(__DIR__ . '/..');
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT']);

    $baseUrl = str_replace('\\', '/', substr($projectRoot, strlen($documentRoot)));
    $baseUrl = rtrim($baseUrl, '/');
    ?>

    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>

<body>

    <header>

        <div class="wrap nav">

            <a class="logo"
                href="<?= e($prefix) ?>index.php">

                Explore<span>Karawang.</span>

            </a>

            <button id="toggle" type="button">
                ☰
            </button>

            <nav id="menu">

                <a href="<?= e($prefix) ?>index.php">
                    Beranda
                </a>

                <a href="<?= e($prefix) ?>wisata.php">
                    Wisata
                </a>

                <?php if (login()): ?>

                    <?php if (admin()): ?>

                        <a href="<?= e($prefix) ?>admin/index.php">
                            Dashboard
                        </a>

                    <?php else: ?>

                        <a href="<?= e($prefix) ?>favorit.php">
                            Favorit
                        </a>

                    <?php endif; ?>

                    <span>

                        Hai,
                        <?= e($_SESSION['user']['nama']) ?>

                    </span>

                    <form
                        action="<?= e($prefix) ?>logout.php"
                        method="post"
                        style="display:inline; margin:0;">

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e($tokenLogout) ?>">

                        <button
                            class="btn small"
                            type="submit">

                            Logout

                        </button>

                    </form>

                <?php else: ?>

                    <a href="<?= e($prefix) ?>login.php">
                        Login
                    </a>

                    <a class="btn small"
                        href="<?= e($prefix) ?>register.php">

                        Daftar

                    </a>

                <?php endif; ?>

            </nav>

        </div>

    </header>

    <main>