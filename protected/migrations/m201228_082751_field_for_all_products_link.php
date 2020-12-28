<?php

class m201228_082751_field_for_all_products_link extends CDbMigration
{
	public function up()
	{
	  Yii::app()->commandRunner->run(['bin/yiic', 'migratemodule', 'up', 'promoCode']);
	}

	public function down()
	{
		echo "m201228_082751_field_for_all_products_link does not support migration down.\n";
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