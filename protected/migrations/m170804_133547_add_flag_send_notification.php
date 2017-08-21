<?php

class m170804_133547_add_flag_send_notification extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{user_profile}}` ADD  `not_send_notification` INT NOT NULL AFTER  `date_burn_score` ;");
	}

	public function down()
	{
		echo "m170804_133547_add_flag_send_notification does not support migration down.\n";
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