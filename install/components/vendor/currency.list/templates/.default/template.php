<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Код валюты</th>
        <th>Дата</th>
        <th>Курс</th>
    </tr>

    <?php if (!empty($arResult['ITEMS'])): ?>
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <tr>
                <td><?= (int)$item['ID'] ?></td>

                <td><?= htmlspecialcharsbx($item['CODE']) ?></td>

                <td>
                    <?php
                    if ($item['DATE'] instanceof \Bitrix\Main\Type\DateTime) {
                        echo $item['DATE']->toString();
                    } else {
                        echo htmlspecialcharsbx($item['DATE']);
                    }
                    ?>
                </td>

                <td><?= htmlspecialcharsbx($item['COURSE']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Нет данных</td>
        </tr>
    <?php endif; ?>
</table>

<div style="margin-top:20px;">
    <?php
    if (isset($arResult['NAV'])) {
        $APPLICATION->IncludeComponent(
            "bitrix:main.pagenavigation",
            "",
            [
                "NAV_OBJECT" => $arResult['NAV'],
                "SEF_MODE" => "N",
                "SHOW_ALWAYS" => false,
            ],
            false
        );
    }
    ?>
</div>