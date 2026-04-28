<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die(); ?>

<form class="fromlist" method="GET" action="">
    <div>
        Код валюты:
        <input type="text" name="CODE" value="<?=htmlspecialchars($arResult['CODE'] ?? '')?>">
    </div>

    <div>
        Курс от:
        <input type="text" name="COURSE_FROM" value="<?=htmlspecialchars($arResult['COURSE_FROM'] ?? '')?>">
        до:
        <input type="text" name="COURSE_TO" value="<?=htmlspecialchars($arResult['COURSE_TO'] ?? '')?>">
    </div>

    <div>
        Дата от:
        <input type="date" name="DATE_FROM" value="<?=htmlspecialchars($arResult['DATE_FROM'] ?? '')?>">
        до:
        <input type="date" name="DATE_TO" value="<?=htmlspecialchars($arResult['DATE_TO'] ?? '')?>">
    </div>

    <button type="submit">Фильтр</button>
</form>