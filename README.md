# Демо: Claude Code skills для Laravel

Пример того, как агент автоматически подхватывает локальные skills для генерации Eloquent-модели и миграции под неё.

## Сценарий

Пользователь даёт **один короткий промпт**:

> создай мне модель User с полями name, surname, berhday_at и sex

Дальше агент сам, без дополнительных вопросов:

1. **Подхватывает skill `model`** — генерирует `app/Models/User.php`:
   - класс `User extends Model`
   - `use SoftDeletes` (по умолчанию включён в skill'е)
   - `$fillable` = `name`, `surname`, `birthday_at`, `sex`
   - `$casts['birthday_at'] = 'date'`
   - опечатку `berhday_at` чинит на `birthday_at`
2. **Подхватывает skill `migration`** (правило skill'а `model`: новая модель → миграция) — генерирует `database/migrations/<timestamp>_create_users_table.php`:
   - колонки в порядке `$fillable`
   - тип `date` для `birthday_at` берётся из `$casts`
   - `timestamps()` + `softDeletes()` в конце

## Структура

```
.
├── app/
│   └── Models/
│       └── User.php
└── database/
    └── migrations/
        └── 2026_05_14_042553_create_users_table.php
```

## Какие skills задействованы

| Skill       | Откуда                                  | Что делает                                  |
|-------------|------------------------------------------|---------------------------------------------|
| `model`     | `.claude/skills/model/SKILL.md`         | Скелет Eloquent-модели с `$fillable`/`$casts`/`SoftDeletes`. |
| `migration` | `.claude/skills/migration/SKILL.md`     | Миграция по существующей модели: читает `$fillable`+`$casts`, мапит на типы колонок. |

## Что демонстрирует пример

- **Цепочка skill'ов из одного промпта.** Пользователь не вызывает `/model` и `/migration` руками — агент сам определяет, что после `model` нужен `migration`.
- **Доменные правила в skill'ах, а не в промпте.** Конвенции (SoftDeletes по умолчанию, маппинг `date` cast → `date` колонка, имя файла миграции с текущим timestamp) живут в SKILL.md, не в инструкции пользователя.
- **Толерантность к опечаткам.** `berhday_at` → `birthday_at` без переспроса (агент работает в режиме «без уточняющих вопросов»).
