<?php

class m170802_144015_add_field_score_burn extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{user_profile}}` ADD  `date_burn_score` DATE NULL DEFAULT NULL AFTER  `score` ;");
	}

	public function down()
	{
		echo "m170802_144015_add_field_score_burn does not support migration down.\n";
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