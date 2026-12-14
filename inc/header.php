<?php

require_once __DIR__ . '/functions.php';

$title = $title ?? 'Explore Karawang';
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

    <link rel="stylesheet" href="/explore_karawang_new/explore_karawang/explore_karawang/assets/css/style.css"> 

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

                            Keluar

                        </button>

                    </form>

                <?php else: ?>

                    <a href="<?= e($prefix) ?>login.php">
                        Masuk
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