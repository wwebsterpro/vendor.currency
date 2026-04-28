<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Context;

Loader::includeModule("vendor.currency");

$request = Context::getCurrent()->getRequest();

$arResult = [
    'CODE' => '',
    'COURSE_FROM' => '',
    'COURSE_TO' => '',
    'DATE_FROM' => '',
    'DATE_TO' => '',
];


if ($request->get('CODE')) {
    $arResult['CODE'] = $request->get('CODE');
}

if ($request->get('COURSE_FROM')) {
    $arResult['COURSE_FROM'] = $request->get('COURSE_FROM');
}

if ($request->get('COURSE_TO')) {
    $arResult['COURSE_TO'] = $request->get('COURSE_TO');
}

if ($request->get('DATE_FROM')) {
    $arResult['DATE_FROM'] = $request->get('DATE_FROM');
}

if ($request->get('DATE_TO')) {
    $arResult['DATE_TO'] = $request->get('DATE_TO');
}

$this->includeComponentTemplate();