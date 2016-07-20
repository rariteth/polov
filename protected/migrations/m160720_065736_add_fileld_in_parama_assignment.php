<?php

class m160720_065736_add_fileld_in_parama_assignment extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_param_assignment}}` ADD `offer` TINYINT( 1 ) NOT NULL ");
	}

	public function down()
	{
		echo "m160720_065736_add_fileld_in_parama_assignment does not support migration down.\n";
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