<?php

class m180723_145720_add_field_price_raw extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product}}` ADD  `price_raw` DECIMAL( 10, 2 ) NOT NULL AFTER  `currency_id`");
	}

	public function down()
	{
		echo "m180723_145720_add_field_price_raw does not support migration down.\n";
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