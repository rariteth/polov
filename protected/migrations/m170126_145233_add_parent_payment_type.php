<?php

class m170126_145233_add_parent_payment_type extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_payment_type}}` ADD  `parent_id` INT( 10 ) UNSIGNED NOT NULL AFTER  `id`, ADD INDEX (`parent_id`) ;");
	}

	public function down()
	{
		echo "m170126_145233_add_parent_payment_type does not support migration down.\n";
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