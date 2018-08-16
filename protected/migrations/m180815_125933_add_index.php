<?php

class m180815_125933_add_index extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE  `oboima_tan`.`oboima_product_collection` ADD INDEX (  `visible` )');
	  $this->execute('ALTER TABLE  `oboima_tan`.`oboima_product_collection` ADD INDEX (  `visible` )');
	  $this->execute('ALTER TABLE  `oboima_tan`.`oboima_product_collection` ADD INDEX (  `visible` )');
	}

	public function down()
	{
		echo "m180815_125933_add_index does not support migration down.\n";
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