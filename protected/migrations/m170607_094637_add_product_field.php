<?php

class m170607_094637_add_product_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `kupimvamvino_product` CHANGE  `warehouse_amount`  `amount_main` INT( 11 ) NOT NULL ;");
		$this->execute("ALTER TABLE {{product}} ADD amount_other INT NOT NULL;");
	}

	public function down()
	{
		echo "m170607_094637_add_product_field does not support migration down.\n";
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