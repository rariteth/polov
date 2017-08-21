<?php

class m170719_082551_add_field_in_product_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `kupimvamvino_product` ADD COLUMN `score_percent` INT(11) NOT NULL");
	}

	public function down()
	{
		echo "m170719_082551_add_field_in_product_table does not support migration down.\n";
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