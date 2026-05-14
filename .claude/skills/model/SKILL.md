---
name: model
description: |
  Создание Eloquent-моделей для Laravel.
---

## Что спросить у пользователя (если не указано)

1. **Имя модели** (PascalCase, единственное число): `User`, `Order`, `Post`.
2. **`$fillable`** — список атрибутов для массового присваивания.
3. **`$casts`** — опционально, мапа `атрибут => тип` (`int`, `bool`,
   `array`, `datetime`, `decimal:2`, enum-класс и т.п.).
4. **SoftDeletes** — по умолчанию **ВКЛЮЧЁН**. Выключать только при явной
   инструкции пользователя.

Если атрибуты уже даны в сообщении — не переспрашивать, генерировать сразу.

## Скелет модели (по умолчанию, с SoftDeletes)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class {ModelName} extends Model
{
    use SoftDeletes;

    protected $fillable = [
        // атрибуты от пользователя
    ];

    protected $casts = [
        // касты, если указаны
    ];
}
```

## Без SoftDeletes (если пользователь явно отказался)

Убрать `use SoftDeletes;` и `use Illuminate\Database\Eloquent\SoftDeletes;`.