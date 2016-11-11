<?php

class m161111_125646_show_status_canceled extends CDbMigration
{
	public function up()
	{
	  $this->execute("UPDATE `{{order_status}}` SET  `visible` =  '1' WHERE `id` = 6; ");
	}

	public function down()
	{
		echo "m161111_125646_show_status_canceled does not support migration down.\n";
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