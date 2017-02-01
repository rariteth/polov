<?php

class m170201_103141_add_show_collection_menu extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product_type}}` ADD  `show_collection_menu` TINYINT( 1 ) NOT NULL AFTER  `visible`");
	}

	public function down()
	{
		echo "m170201_103141_add_show_collection_menu does not support migration down.\n";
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