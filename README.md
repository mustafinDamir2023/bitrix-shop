# Bitrix Shop (D7)

Учебный интернет-магазин на 1С-Битрикс: каталог, корзина через D7 API.

## Стек
- 1С-Битрикс (D7), PHP 8.2, MySQL 8 (Percona)
- Docker / Docker Compose

## Запуск локально
```bash
cp .env.example .env
docker compose up -d --build
Сайт: http://localhost:8588

Деплой на VPS
См. deploy/docker-compose.prod.yml, порт 8090.
