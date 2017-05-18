<?php

class m170518_075005_add_amount_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{product}} ADD warehouse_amount INT NOT NULL;");
	}

	public function down()
	{
		echo "m170518_075005_add_amount_field does not support migration down.\n";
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