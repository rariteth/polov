<?php

class m210211_135605_add_field_xml extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{product_img}}` ADD `xml` INT(0) NOT NULL AFTER `filter`');
	  $this->execute('UPDATE `product_img` SET `xml`= 1 WHERE `type` = "main"');
	}

	public function down()
	{
		echo "m210211_135605_add_field_xml does not support migration down.\n";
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