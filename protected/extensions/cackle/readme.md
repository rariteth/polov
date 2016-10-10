Как подключить
=========================

1) Создаем таблицы выполнив команду миграции с параметрами:

  protected/yiic migrate up --migrationPath=frontend.extensions.cackle.migrations

2) Создаем конфиг

  Копируем файл из protected/extensions/cackle/cackle.php.sample в protected/config/cackle.php
  Задаем все параметры.

  Посмотреть можно:
  http://admin.cackle.me/site/(id проекта)/review/install
  Внизу вкладка "CMS Платформа"

3) Прописываем компонент в protected/config/frontend.php

    'components' => array(
      ....
      'cackle' => array(
        'class' => 'ext.cackle.Cackle',
      ),
      ....
    );

4) Регистрируем консольную команду в protected/config/console.php

    Добавляем путь к коммаде в $config['commandMap']

    $config['commandMap'] = array(
      ....
      'cackle' => array(
        'class' => 'frontend.extensions.cackle.commands.CackleCommand',
      ),
      ....
    );

    команда по новой импортирует все записи:
      protected/yiic cackle sync --mode=clear

    команды обновляют только измененные:
      protected/yiic cackle sync --mode=update
    или
      protected/yiic cackle sync

    команда экспоитирует все коментарии в cackle:
      protected/yiic cackle export --t=comments

    команда экспоитирует все отзывы в cackle:
      protected/yiic cackle export --t=reviews

5) Прописываем команду обновления в cron
  0 4 */1 * * /usr/local/bin/php /usr/www/проект/html/protected/yiic cackle sync 1>/dev/null