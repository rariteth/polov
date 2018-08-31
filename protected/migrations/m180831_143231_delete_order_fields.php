<?php

class m180831_143231_delete_order_fields extends CDbMigration
{
	public function up()
	{
    $this->execute('TABLE `{{order}}` DROP `source`');
    $this->execute('TABLE `{{order}}` DROP `guid`');
	}

	public function down()
	{
		echo "m180831_143231_delete_order_fields does not support migration down.\n";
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