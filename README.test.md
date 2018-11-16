# Tесты phpUnit

## Создание тестов

Создаем папку test (например в экстеншене или модуле). В ней создаем файл phpunit.xml c содержимым

```
<phpunit
    colors="true"
    stopOnFailure="false"
    bootstrap="../../../../tests/bootstrap.php"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true">
</phpunit>
```

Где bootstrap должен содежать относительный путь до файла project/protected/tests/bootstrap.php

Пеперь создаем подпапку unit в которой и будут лежать тесты.

Получилать структура
```

test
 |__unit
 |   |_MyTest.php - файл с тестом
 |__phpunit.xml
 
```

## Запуск тестов в phpStorm

В PhpStorm при создание тестов нужно указать путь к тесту (Directory)
и путь к кофимгарации phpunit.xml (Use alternative configuration file).
 