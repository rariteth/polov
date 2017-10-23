<?php

class m171020_060746_add_set_discount_matrix extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `kupimvamvino_product` ADD  `set_discount_matrix` TEXT NOT NULL AFTER  `set` ;");
	}

	public function down()
	{
		echo "m171020_060746_add_set_discount_matrix does not support migration down.\n";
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