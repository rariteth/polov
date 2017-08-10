<?php

class m170731_130708_add_score_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{user_profile}}` ADD  `score` INT NOT NULL AFTER  `discount` ;");
	}

	public function down()
	{
		echo "m170731_130708_add_score_fields does not support migration down.\n";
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