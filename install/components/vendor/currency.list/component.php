<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Context;
use Bitrix\Main\UI\PageNavigation;
use Vendor\Currency\CurrencyTable;

Loader::includeModule("vendor.currency");

$request = Context::getCurrent()->getRequest();

$nav = new PageNavigation("nav");
$nav->allowAllRecords(true)
    ->setPageSize($arParams["PAGE_SIZE"] ?? 10)
    ->initFromUri();

$filter = [];

if ($request->get('CODE')) {
    $filter['=CODE'] = $request->get('CODE');
}

if ($request->get('COURSE_FROM')) {
    $filter['>=COURSE'] = (float)$request->get('COURSE_FROM');
}

if ($request->get('COURSE_TO')) {
    $filter['<=COURSE'] = (float)$request->get('COURSE_TO');
}

if ($request->get('DATE_FROM')) {
    $phpDate = new \DateTime($request->get('DATE_FROM') . ' 00:00:00');
    $filter['>=DATE'] = \Bitrix\Main\Type\DateTime::createFromPhp($phpDate);
}

if ($request->get('DATE_TO')) {
    $phpDate = new \DateTime($request->get('DATE_TO') . ' 23:59:59');
    $filter['<=DATE'] = \Bitrix\Main\Type\DateTime::createFromPhp($phpDate);
}

$result = CurrencyTable::getList([
    'select' => $arParams['FIELDS'] ?? ['ID','CODE','DATE','COURSE'],
    'filter' => $filter,
    'order'  => ['DATE' => 'DESC'],
    'limit'  => $nav->getLimit(),
    'offset' => $nav->getOffset(),
    'count_total' => true,
]);

$nav->setRecordCount($result->getCount());

$arResult['ITEMS'] = $result->fetchAll();
$arResult['NAV'] = $nav;

$this->includeComponentTemplate();