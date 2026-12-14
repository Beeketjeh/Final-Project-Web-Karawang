<?php

// PBO - Namespace: mengelompokkan class statistik.
namespace App\Statistik;

// PBO - Interface: kontrak method statistik.
interface StatistikInterface
{
    public function hitung(): int;

    public function getLabel(): string;
}