<?php

class m160901_125751_add_field_in_product_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product}}` ADD  `found_cheaper` TINYINT NOT NULL AFTER  `sale` ;");
	}

	public function down()
	{
		echo "m160901_125751_add_field_in_product_table does not support migration down.\n";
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