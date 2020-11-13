<?php

class m201113_141317_add_field_details_for_order_payment extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_payment}}` ADD `details` MEDIUMTEXT NOT NULL COMMENT 'JSON' AFTER `captured_status`");
	}

	public function down()
	{
		echo "m201113_141317_add_field_details_for_order_payment does not support migration down.\n";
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