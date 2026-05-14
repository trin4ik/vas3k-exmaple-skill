---
name: migration
description: |
  Создание Laravel-миграций по существующей Eloquent-модели. 
  Всегда создавать миграцию для новых моделей, если её нет
---
## Алгоритм

1. **Найти модель** (обычно `app/Models/{Name}.php`). Если путь не дан —
   спросить или поискать по имени класса.
2. **Прочитать**:
   - `$fillable` — список колонок.
   - `$casts` — мапа `колонка => тип` для вывода типов.
   - наличие `use SoftDeletes;` — нужен `deleted_at`.
   - наличие `public $timestamps = false;` — отключить `timestamps()`.
   - кастомные `$table`, `$primaryKey` — учесть.
3. **Сгенерировать миграцию** в `database/migrations/` с именем вида
   `YYYY_MM_DD_HHMMSS_create_{table}_table.php` (текущая дата/время).

## Маппинг $casts → тип колонки

| Cast                  | Колонка                            |
|-----------------------|------------------------------------|
| `int`, `integer`      | `integer`                          |
| `float`, `double`     | `double`                           |
| `decimal:2`           | `decimal($col, 8, 2)`              |
| `bool`, `boolean`     | `boolean`                          |
| `string`              | `string`                           |
| `array`, `json`,`object`,`collection` | `json`                  |
| `date`                | `date`                             |
| `datetime`, `immutable_datetime` | `dateTime` (или `timestamp`) |
| `timestamp`           | `timestamp`                        |
| enum-класс (`Foo::class`) | `string` (или `enum` если known cases) |

Если каста нет — дефолт `string`. Для колонок `*_id` — `foreignId` (или
`unsignedBigInteger`) + потенциальный `constrained()`. Спросить если не
уверен.

## Имя таблицы

- `$table` из модели, если задан.
- Иначе — snake_case + plural имени класса (стандарт Laravel:
  `User` → `users`, `OrderItem` → `order_items`).

## Скелет миграции

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{table}', function (Blueprint $table) {
            $table->id();

            // колонки из $fillable, тип — из $casts
            // $table->foreignId('user_id')->constrained();
            // $table->string('status');
            // $table->decimal('total', 8, 2);

            $table->timestamps();
            // $table->softDeletes();   // если в модели use SoftDeletes
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{table}');
    }
};
```

## Правила

- Колонки в миграции — строго порядок из `$fillable`.
- `id()` первым, `timestamps()` в конце, `softDeletes()` после `timestamps()`.
- Если в модели `$timestamps = false` — не добавлять `timestamps()`.
- `nullable()` ставить только если пользователь явно сказал или каст
  предполагает (`?type` в PHP 8). По умолчанию NOT NULL.
- Для FK-колонок (`*_id`) — `foreignId('user_id')->constrained()` если
  понятно на какую таблицу ссылается, иначе `unsignedBigInteger('user_id')`.
- Индексы (`unique`, `index`) — не добавлять без явной просьбы.
- Имя файла: `date('Y_m_d_His')` + `_create_{table}_table.php`.
