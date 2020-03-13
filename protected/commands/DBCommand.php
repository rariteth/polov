<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DBCommand extends AbstractConsoleCommand
{
  protected $tables = [
    'association',
    'banner',
    'banner_period',
    'callback',
    'contact',
    'contact_field',
    'contact_group',
    'contact_image',
    'contact_textblock',
    'faceted_parameter',
    'faceted_search',
    'filter',
    'fulltext_search',
    'gallery',
    'gallery_image',
    'geoip',
    'info',
    'info_files',
    'menu',
    'menu_custom_item',
    'menu_custom_item_data',
    'menu_item',
    'migration',
    'news',
    'news_img',
    'news_section',
    'notification',
    'order',
    'order_delivery',
    'order_delivery_type',
    'order_delivery_type_item',
    'order_payment',
    'order_payment_type',
    'order_payment_type_item',
    'order_product',
    'order_product_history',
    'order_product_item',
    'order_promo_code',
    'order_status',
    'order_status_history',
    'platron_payment_type',
    'product',
    'product_assignment',
    'product_assignment_content',
    'product_category',
    'product_collection',
    'product_common_association',
    'product_currency',
    'product_dump',
    'product_group',
    'product_img',
    'product_offer',
    'product_offer_param',
    'product_param',
    'product_param_assignment',
    'product_param_name',
    'product_param_variant',
    'product_partition',
    'product_section',
    'product_text',
    'product_tree_assignment',
    'product_type',
    'product_unit',
    'promo_code',
    'promo_code_period',
    'remainder',
    'response',
    'seo_canonical',
    'seo_counters',
    'seo_link',
    'seo_link_block',
    'seo_link_section',
    'seo_meta_mask',
    'seo_meta_route',
    'seo_redirect',
    'seo_sitemap_exclusion',
    'seo_sitemap_route',
    'settings',
    'settings_grid',
    'tag',
    'tag_item',
    'text_block',
    'user',
    'user_profile',
    'user_social',
  ];

  public function actionSetAutoincrement($table, $value = 1)
  {
    $this->setAutoincrement($table, $value);
  }

  public function actionClearTable($table)
  {
    $this->executeSql("SET foreign_key_checks = 0");
    $this->executeSql(Yii::app()->db->schema->truncateTable('{{'.$table.'}}'));
    $this->executeSql("SET foreign_key_checks = 1");
    $this->setAutoincrement($table, 1);
  }

  public function actionClearAllTable()
  {
    $this->executeSql("SET foreign_key_checks = 0");


    foreach($this->tables as $tableName)
    {
      if($tableData = Yii::app()->db->schema->getTable('{{'.$tableName.'}}'))
        $this->executeSql(Yii::app()->db->schema->truncateTable('{{'.$tableName.'}}'));
    }

    $this->executeSql("SET foreign_key_checks = 1");
  }

  private function setAutoincrement($table, $value)
  {
    $this->executeSql("ALTER TABLE `{{".$table."}}` AUTO_INCREMENT = ".intval($value));
  }


  /**
   * @param null $host адрес сервера mysql. По умолчанию берётся из .env
   * @param null $port порт сервера mysql. По умолчанию равен 3306
   * @param null $user пользователь. По умолчанию берётся из .env
   * @param null $password пароль. По умолчанию берётся из .env
   * @param null $database имя базы данных. По умолчанию берётся из .env
   * @param null $file Абсолютныйпуть куда должен быть сохранен дамп. По умолчанию равен APP_DIR/.sql/${database}.sql
   */
  public function actionDump($host = null, $port = null, $user = null, $password = null, $database = null, $file = null)
  {
    $host = $host ?? env('DB_HOST');
    $port = $port ?? 3306;
    $user = $user ?? env('DB_USER');
    $password = $password ?? env('DB_PASS');
    $database = $database ?? env('DB_NAME');
    $resultFile = $file ?? __DIR__.'/../../.sql/'.$database.'.sql';

    $command = 'mysqldump --host=%s --port=%s --user=%s --password=%s --result-file=%s %s';
    $command = sprintf($command, $host, $port, $user, $password, $resultFile, $database);

    echo exec($command);
  }

  public function actionRestore($host = null, $port = null, $user = null, $password = null, $database = null, $file = null)
  {
    $host = $host ?? env('DB_HOST');
    $port = $port ?? 3306;
    $user = $user ?? env('DB_USER');
    $password = $password ?? env('DB_PASS');
    $database = $database ?? env('DB_NAME');
    $dump = $file ?? __DIR__.'/../../.sql/'.$database.'.sql';

    $command = 'mysql --host=%s --port=%s --user=%s --password=%s %s < %s';
    $command = sprintf($command, $host, $port, $user, $password, $database, $dump);

    echo exec($command);
  }

  public function actionApplySchema()
  {
    list($host, $port, $user, $password, $database) = $this->loadDbVariables();
    $dump = $dump ?? __DIR__.'/../../.sql/schema.sql';

    $command = 'mysql --host=%s --port=%s --user=%s --password=%s %s < %s';
    $command = sprintf($command, $host, $port, $user, $password, $database, $dump);

    $this->truncateAllTables();

    echo exec($command);
  }

  public function actionCreateSchema()
  {
    list($host, $port, $user, $password, $database) = $this->loadDbVariables();
    $dump = $dump ?? __DIR__.'/../../.sql/schema.sql';

    if( file_exists($dump) )
    {
      if( !$this->confirm('Файл schema.sql уже сушествует. Заменить его?', false) )
        return;
    }

    $command = "mysqldump --host=%s --port=%s --user=%s --password=%s   --add-drop-table  --no-data  %s | sed 's/ AUTO_INCREMENT=[0-9]*\b//g' > %s";
    $command = sprintf($command, $host, $port, $user, $password, $database, $dump);
    echo exec($command);
  }

  public function actionCreateDB()
  {
    list($host, $port, $user, $password, $database) = $this->loadDbVariables();
    $sqlCheckDB = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$database}'";

    if( !$this->executeSqlInConsole($sqlCheckDB) )
    {
      $this->executeSqlInConsole("CREATE DATABASE IF NOT EXISTS \`{$database}\`");
    }
    else
    {
      echo 'DB "'.$database.'" already exists'.PHP_EOL;
    }
  }

  public function actionBootstrap()
  {
    $this->actionCreateDB();
    $this->actionApplySchema();

    $runner = new CConsoleCommandRunner();
    $runner->commands = [
      'rbac' => ['class' => 'frontend.commands.RbacCommand'],
      'migrate' => ['class' => 'system.cli.commands.MigrateCommand']
    ];

    $runner->run(['yiic', 'migrate', 'up', '--interactive=0']);
    $runner->run(['yiic', 'rbac', 'reset']);
  }

  protected function truncateAllTables()
  {
    $command = "SET FOREIGN_KEY_CHECKS = 0;
      SELECT @str := CONCAT('TRUNCATE TABLE ', table_schema, '.', table_name, ';')
      FROM   information_schema.tables
      WHERE  table_type   = 'BASE TABLE'
        AND  table_schema IN ('".env('DB_NAME')."');
      
      PREPARE stmt FROM @str;
      
      EXECUTE stmt;
      
      DEALLOCATE PREPARE stmt;
      
      SET FOREIGN_KEY_CHECKS = 1;";

    $this->executeSql($command);
  }

  protected function loadDbVariables()
  {
    $host = $host ?? env('DB_HOST');
    $port = $port ?? 3306;
    $user = $user ?? env('DB_USER');
    $password = $password ?? env('DB_PASS');
    $database = $database ?? env('DB_NAME');

    return [$host, $port, $user, $password, $database];
  }

  private function executeSql($sql)
  {
    return Yii::app()->db->schema->commandBuilder->createSqlCommand($sql)->execute();
  }

  private function executeSqlInConsole($sql)
  {
    list($host, $port, $user, $password, $database) = $this->loadDbVariables();
    $command = 'mysql --host=%s --port=%s --user=%s --password=%s -e "%s"';
    $command = sprintf($command, $host, $port, $user, $password, $sql);

    $result = exec($command);
    return $result;
  }
}