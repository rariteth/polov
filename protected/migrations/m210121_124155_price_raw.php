<?php

class m210121_124155_price_raw extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_offer}}` ADD `price_raw` DECIMAL(10,2) NOT NULL AFTER `url`");
	  $this->execute("UPDATE `{{product_offer}}` SET price_raw = price WHERE 1");
	}

	public function down()
	{
		echo "m210121_124155_price_raw does not support migration down.\n";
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