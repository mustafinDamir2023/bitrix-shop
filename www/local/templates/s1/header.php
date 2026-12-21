<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?$APPLICATION->ShowHead();?>
    <title><?$APPLICATION->ShowTitle();?></title>
    <link rel="stylesheet" href="/local/templates/s1/styles.css">
</head>
<body>
    <?$APPLICATION->ShowPanel();?>

    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="logo">Мой сайт на Bitrix</a>
            <nav class="site-nav">
                <a href="/">Главная</a>
                <a href="/catalog/">Каталог</a>
                <a href="/cart/">Корзина</a>
            </nav>
        </div>
    </header>

    <main class="container site-main">