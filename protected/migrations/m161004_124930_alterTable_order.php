<?php

class m161004_124930_alterTable_order extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  {{order}} ADD  `market_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->createIndex('idx_order_marketId', '{{order}}', 'market_id');
	}

	public function down()
	{
		echo "m161004_124930_alterTable_order does not support migration down.\n";
		return false;
	}

	/*
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
	}

	public function safeDown()
	{
	}
	*/
}