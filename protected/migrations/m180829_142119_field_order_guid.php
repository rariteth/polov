<?php

class m180829_142119_field_order_guid extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{order}}` ADD `guid` VARCHAR( 255 ) NULL AFTER  `external_id` , ADD UNIQUE ( `guid` )');
	  $this->execute('ALTER TABLE `{{order}}` ADD `source` VARCHAR( 255 ) NOT NULL DEFAULT  \'\' AFTER  `guid` , ADD INDEX (  `source` )');
	}

	public function down()
	{
		echo "m180829_142119_field_order_guid does not support migration down.\n";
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