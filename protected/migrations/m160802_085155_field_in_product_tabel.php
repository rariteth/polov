<?php

class m160802_085155_field_in_product_tabel extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product}}` ADD  `sale` TINYINT( 1 ) NOT NULL AFTER  `xml`");
		$this->execute("ALTER TABLE  `{{product}}` ADD  `special_price` TINYINT( 1 ) NOT NULL AFTER  `_delimiter_`");
	}

	public function down()
	{
		echo "m160802_085155_field_in_product_tabel does not support migration down.\n";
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