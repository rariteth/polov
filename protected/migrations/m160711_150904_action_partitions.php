<?php

class m160711_150904_action_partitions extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{action}}` ADD `partition_id` INT NOT NULL AFTER `position`");
	}

	public function down()
	{
		echo "m160711_150904_action_partitions does not support migration down.\n";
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