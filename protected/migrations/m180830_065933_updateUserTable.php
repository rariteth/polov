<?php

class m180830_065933_updateUserTable extends CDbMigration
{
    protected static $table = '{{user}}';

	public function safeUp()
	{
	    $this->dropColumn(self::$table, 'minishop_operator');
	    $this->dropColumn(self::$table, 'callcenter_operator');
	    $this->dropColumn(self::$table, 'callcenter_operator_id');

	    $this->addColumn(self::$table, 'external_id', "varchar(255) NOT NULL");
	    $this->addColumn(self::$table, 'manager', "tinyint(1) NOT NULL DEFAULT '0'");

	    $this->createIndex('external_id', self::$table, 'external_id');
	    $this->createIndex('manager', self::$table, 'manager');
	}

	public function safeDown()
	{
	    $this->dropIndex('external_id', self::$table);
	    $this->dropIndex('manager', self::$table);

	    $this->dropColumn(self::$table, 'external_id');
	    $this->dropColumn(self::$table, 'manager');

	    $this->addColumn(self::$table, 'minishop_operator', "tinyint(1) NOT NULL DEFAULT '0'");
	    $this->addColumn(self::$table, 'callcenter_operator', "tinyint(1) NOT NULL");
	    $this->addColumn(self::$table, 'callcenter_operator_id', "varchar(255) NOT NULL");
	}
}

/*
CREATE TABLE `oboima_user` (
 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
 `date_create` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
 `login` varchar(255) NOT NULL,
 `password_hash` varchar(255) NOT NULL,
 `email` varchar(255) NOT NULL,
 `restore_code` varchar(255) NOT NULL,
 `type` varchar(255) NOT NULL DEFAULT 'user',
 `minishop_operator` tinyint(1) NOT NULL DEFAULT '0',
 `callcenter_operator` tinyint(1) NOT NULL,
 `callcenter_operator_id` varchar(255) NOT NULL,
 `visible` tinyint(1) NOT NULL DEFAULT '1',
 `subscribed` int(1) NOT NULL,
 PRIMARY KEY (`id`),
 KEY `email` (`email`),
 KEY `login` (`login`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8
 */