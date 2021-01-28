<?php

class m210127_074303_product_expense extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD COLUMN `expense_on_unit` DECIMAL (10,2) NOT null AFTER `value_in_pack`");
	}

	public function down()
	{
		echo "m210127_074303_product_expense does not support migration down.\n";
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