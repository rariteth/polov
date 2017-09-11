<?php

class m170822_125539_add_field_minimal extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_section}}` ADD `minimal_price` DECIMAL( 10, 2 ) NOT NULL AFTER  `notice`");
	}

	public function down()
	{
		echo "m170822_125539_add_field_minimal does not support migration down.\n";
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