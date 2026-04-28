<?php

require_once __DIR__ . '/../lib/CurrencyTable.php';

use Bitrix\Main\ModuleManager;
use Bitrix\Main\Application;
use Vendor\Currency\CurrencyTable;

class vendor_currency extends CModule
{
    public $MODULE_ID = "vendor.currency";
    public $MODULE_VERSION = "1.0.0";
    public $MODULE_VERSION_DATE = "2026-04-28";
    public $MODULE_NAME = "Курсы валют";
    public $MODULE_DESCRIPTION = "Модуль валют";

    public function DoInstall()
    {
        $this->InstallDB();
        $this->InstallFiles();
        ModuleManager::registerModule($this->MODULE_ID);
    }

    public function DoUninstall()
    {
        $this->UnInstallDB();
        $this->UnInstallFiles();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        \Vendor\Currency\CurrencyTable::getEntity()->createDbTable();
    }

    public function UnInstallDB()
    {
        $connection = Application::getConnection();
        $connection->queryExecute("DROP TABLE IF EXISTS b_vendor_currency");
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__ . "/components",
            $_SERVER["DOCUMENT_ROOT"] . "/local/components",
            true,
            true
        );
    }

    public function UnInstallFiles()
    {
        DeleteDirFilesEx("/local/components/vendor/currency.list");
        DeleteDirFilesEx("/local/components/vendor/currency.filter");
    }
}