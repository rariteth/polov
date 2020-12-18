<?php

class m201218_073839_gift_makert_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `gift_group` ADD COLUMN  `url` VARCHAR (255) NOT NULL");
	  $this->execute("ALTER TABLE `gift_group` ADD COLUMN  `market_xml` INT (1) NOT NULL");
	}

	public function down()
	{
		echo "m201218_073839_gift_makert_fields does not support migration down.\n";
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