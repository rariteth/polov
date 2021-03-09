<?php

class m210305_125408_add_flag_for_all_products_in_gift_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `gift_group` ADD COLUMN `for_all_products` TINYINT (1) NOT NULL");
	}


	public function down()
	{
		echo "m210305_125408_add_flag_for_all_products_in_gift_table does not support migration down.\n";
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