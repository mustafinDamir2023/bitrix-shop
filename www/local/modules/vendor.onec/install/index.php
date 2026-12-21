<?php
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Loader;

class vendor_onec extends CModule
{
    public $MODULE_ID = 'vendor.onec';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include(__DIR__ . '/version.php');
        
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = 'Интеграция с 1С (Vendor)';
        $this->MODULE_DESCRIPTION = 'Модуль для синхронизации товаров и заказов с 1С через API';
        $this->PARTNER_NAME = 'Vendor';
        $this->PARTNER_URI = 'https://example.com';
    }

    public function DoInstall()
    {
        // 1. Регистрируем модуль в системе
        ModuleManager::registerModule($this->MODULE_ID);
        
        // 2. Подключаем наш модуль, чтобы сработала автозагрузка ORM
        Loader::includeModule($this->MODULE_ID);
        
        // 3. Создаём таблицу в БД на основе описания в ProductTable
        \Vendor\Onec\ProductTable::getEntity()->createDbTable();

        // 4. Регистрация агента (раскомментируем на Дне 2, когда создадим класс SyncAgent)
        \CAgent::AddAgent(
            '\\Vendor\\Onec\\SyncAgent::run();',
            'vendor.onec',
            'N',
            3600,
            '',
            'Y',
            '',
            100,
            false,
            false
        );
    }

public function DoUninstall()
{
    // 1. КРИТИЧНО: удаляем всех агентов модуля, иначе они останутся "висячими"
    //    и будут падать при каждом хите после удаления модуля.
    \CAgent::RemoveModuleAgents($this->MODULE_ID);

    // 2. Пробуем удалить таблицу, но не даём этому уронить процесс удаления
    try {
        if (Loader::includeModule($this->MODULE_ID)) {
            $entity = \Vendor\Onec\ProductTable::getEntity();
            $connection = $entity->getConnection();
            $tableName = $entity->getTableName();

            // Проверяем существование таблицы ПЕРЕД удалением
            if ($connection->isTableExists($tableName)) {
                $connection->query('DROP TABLE `' . $tableName . '`');
            }
        }
    } catch (\Throwable $e) {
        // Логируем ошибку, но НЕ прерываем удаление модуля
        \Bitrix\Main\Diag\Debug::writeToFile(
            $e->getMessage(),
            'Uninstall error',
            '/upload/logs/onec_uninstall.log'
        );
    }

    // 3. Регистрируем удаление модуля в системе
    ModuleManager::unRegisterModule($this->MODULE_ID);
}
}