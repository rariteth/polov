<?php

class m170804_145606_add_usubscribe_hash extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{user_profile}}` ADD  `unsubscribe_notification_hash` VARCHAR( 32 ) NOT NULL AFTER `not_send_notification` ;");
	}

	public function down()
	{
		echo "m170804_145606_add_usubscribe_hash does not support migration down.\n";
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