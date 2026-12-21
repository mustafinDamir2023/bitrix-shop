<?php
namespace Vendor\Onec;

class SyncAgent
{
    public static function run(): string
    {
        $logFile = $_SERVER['DOCUMENT_ROOT'] . '/upload/logs/onec_agent.log';
        file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] Агент запущен\n", FILE_APPEND);

        try {
            $service = new OneCService();
            $count = $service->syncProducts();
            file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] Синхронизировано товаров: {$count}\n", FILE_APPEND);
        } catch (\Throwable $e) {
            file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] ОШИБКА: " . $e->getMessage() . "\n", FILE_APPEND);
        }

        return '\\Vendor\\Onec\\SyncAgent::run();';
    }
}