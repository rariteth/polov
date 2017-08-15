<?php

class m170804_072506_command extends CDbMigration
{
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
		$this->createTable('{{command}}', [
			'id' => 'pk',
			'name' => 'varchar (255) NOT NULL',
			'handler' => 'varchar (255) NOT NULL',
			'status' => 'smallint NOT NULL DEFAULT 1',
			'created' => 'timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP',
			'updated' => 'datetime NOT NULL',
			'log' => 'text',
			'params' => 'text',
			'used_memory' => 'varchar(255) DEFAULT NULL',
		], 'ENGINE=InnoDB DEFAULT CHARSET=utf8');
	}

	public function safeDown()
	{
		$this->dropTable('{{command}}');
		return true;
	}
}