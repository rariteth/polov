<?php

class m160713_093152_add_product_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product}}` ADD  `rent` TINYINT( 1 ) NOT NULL AFTER  `better_price`");
	}

	public function down()
	{
		echo "m160713_093152_add_product_field does not support migration down.\n";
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