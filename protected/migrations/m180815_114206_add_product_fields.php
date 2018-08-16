<?php

class m180815_114206_add_product_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE  `{{product}}` ADD  `hide_price` TINYINT( 1 ) NOT NULL DEFAULT  \'0\'');

	}

	public function down()
	{
		echo "m180815_114206_add_product_fields does not support migration down.\n";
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