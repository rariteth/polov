<?php

use argilla\modules\remainder\RemainderConfig;

class m000000_000000_new_payment_schema extends CDbMigration
{
  public function up()
  {
    $remindersDbConnection = RemainderConfig::getInstance()->getDbConnection();
    $commandBuilder = $remindersDbConnection->getSchema()->getCommandBuilder();
    $this->createTables($commandBuilder);

    $this->createTestDb($commandBuilder);
  }

  public function down()
  {
    echo "m000000_000000_new_payment_schema does not support migration down.\n";

    return false;
  }

  private function createTables(\CDbCommandBuilder $commandBuilder)
  {
    $commandBuilder->createSqlCommand('SET AUTOCOMMIT = 0');
    $commandBuilder->createSqlCommand('START TRANSACTION');

    $commandBuilder->createSqlCommand('CREATE TABLE `{{payment_system_type}}` (
        `id` int(10) UNSIGNED NOT NULL,
        `name` varchar(255) NOT NULL,
        `description` text NOT NULL,
        `custom_fields_schema` text NOT NULL,
        `active` tinyint(1) NOT NULL,
        `factory_class` varchar(255) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
      ')->execute();

    $commandBuilder->createSqlCommand('ALTER TABLE `{{payment_system_type}}` ADD PRIMARY KEY (`id`)')->execute();
    $commandBuilder->createSqlCommand('ALTER TABLE `{{payment_system_type}}` MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT')->execute();

    $commandBuilder->createSqlCommand('ALTER TABLE `{{payment_system}}` ADD FOREIGN KEY (`merchant_id`) REFERENCES `merchant`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');

    $commandBuilder->createSqlCommand('CREATE TABLE `{{payment_system}}` (
        `merchant_id` int(10) UNSIGNED NOT NULL,
        `payment_system_type_id` int(10) UNSIGNED NOT NULL,
        `custom_fields` text NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8')->execute();

    $commandBuilder->createSqlCommand('ALTER TABLE `{{payment_system}}`  ADD CONSTRAINT `payment_system_ibfk_1` FOREIGN KEY (`payment_system_type_id`) REFERENCES `{{payment_system_type}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE');

    $commandBuilder->createSqlCommand('COMMIT')->execute();
  }

  private function createTestDb(\CDbCommandBuilder $commandBuilder)
  {
    //if( env('APP_ENV') != 'dev' ) не работает в консоле, нужно придумать что то еще
      //return;

    $dbName = env('TEST_REMINDER_DB_NAME', env('REMINDER_DB_NAME', env('DB_NAME').'-reminders').'-test');

    $commandBuilder->createSqlCommand('CREATE DATABASE IF NOT EXISTS `'.$dbName.'`')->execute();

    putenv('TEST_REMINDER_DB_NAME='.$dbName);

    $dbConnection = \argilla\modules\paymentSystem\tests\dataMapper\DbConnectionFactory::create();

    $this->createTables($dbConnection->getSchema()->commandBuilder);
  }
}