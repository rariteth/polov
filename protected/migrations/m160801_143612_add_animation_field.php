<?php

class m160801_143612_add_animation_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product_type}}` ADD  `icon_frame` INT NOT NULL AFTER  `icon`");
	}

	public function down()
	{
		echo "m160801_143612_add_animation_field does not support migration down.\n";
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