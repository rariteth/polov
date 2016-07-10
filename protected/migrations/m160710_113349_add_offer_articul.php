<?php

class m160710_113349_add_offer_articul extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product_offer}}` ADD  `articul` VARCHAR( 255 ) NOT NULL AFTER  `sync_id`");
	}

	public function down()
	{
		echo "m160710_113349_add_offer_articul does not support migration down.\n";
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