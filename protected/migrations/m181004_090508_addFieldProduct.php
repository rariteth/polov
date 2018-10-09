<?php

class m181004_090508_addFieldProduct extends CDbMigration
{
	public function up()
	{
    $this->execute("ALTER TABLE `{{product}}` ADD `ts_create` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `hide_price`");
    $this->execute("ALTER TABLE `{{product}}` CHANGE `novelty` `novelty` TINYINT(1) NOT NULL DEFAULT '1';");
	}

	public function down()
	{
		echo "m181004_090508_addFieldProduct does not support migration down.\n";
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