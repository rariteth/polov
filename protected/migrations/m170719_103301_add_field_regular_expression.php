<?php

class m170719_103301_add_field_regular_expression extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `kupimvamvino_product_text` ADD COLUMN `regular_expression` TINYINT(1) NOT NULL");
	}

	public function down()
	{
		echo "m170719_103301_add_field_regular_expression does not support migration down.\n";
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