<?php

class m160805_073813_change_faceted_search extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_search}}` CHANGE  `value`  `value` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL");
		$this->execute("ALTER TABLE  `{{faceted_search}}` ADD UNIQUE  `unique` (  `product_id` ,  `param_id` ,  `value` )");
	}

	public function down()
	{
		echo "m160805_073813_change_faceted_search does not support migration down.\n";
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