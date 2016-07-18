<?php

class m160718_100357_add_dump_for_offer extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_offer}}` ADD  `dump` TINYINT( 1 ) NOT NULL AFTER  `visible`");
	}

	public function down()
	{
		echo "m160718_100357_add_dump_for_offer does not support migration down.\n";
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