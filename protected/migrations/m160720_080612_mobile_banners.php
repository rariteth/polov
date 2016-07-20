<?php

class m160720_080612_mobile_banners extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{banner}}` ADD `img_mobile` VARCHAR( 255 ) NOT NULL AFTER `img`");
	}

	public function down()
	{
		echo "m160720_080612_mobile_banners does not support migration down.\n";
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