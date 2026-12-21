<?php
namespace Vendor\Onec\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\ActionFilter;
use Vendor\Onec\OneCService;

class SyncController extends Controller
{
    public function getDefaultFilters(): array
    {
        return [
            new ActionFilter\HttpMethod([
                ActionFilter\HttpMethod::METHOD_POST,
                ActionFilter\HttpMethod::METHOD_GET,
            ]),
        ];
    }

    public function syncAction(): array
    {
        $token = $this->request->getHeader('Authorization');
        $validToken = 'Bearer your-1c-token';

        if ($token !== $validToken) {
            $this->addError([
                'code' => 'AUTH_ERROR',
                'message' => 'Неверный токен авторизации',
            ]);
            return [];
        }

        try {
            $service = new OneCService();
            $count = $service->syncProducts();

            return [
                'status' => 'ok',
                'count' => $count,
                'message' => "Синхронизировано товаров: {$count}",
            ];
        } catch (\Throwable $e) {
            $this->addError([
                'code' => 'SYNC_ERROR',
                'message' => $e->getMessage(),
            ]);
            return [];
        }
    }
}
