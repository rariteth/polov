<?php

class m160811_135216_add_brand_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_category}}` ADD `img_popular` VARCHAR( 255 ) NOT NULL AFTER  `img`");
		$this->execute("ALTER TABLE `{{product_category}}` ADD `popular` TINYINT( 1 ) NOT NULL AFTER  `main`");
	}

	public function down()
	{
		echo "m160811_135216_add_brand_fields does not support migration down.\n";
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