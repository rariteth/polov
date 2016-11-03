<?php

class m161103_113702_add_field_in_partition_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_partition}}` ADD  `features` TEXT NOT NULL AFTER  `text_delivery_list` ;");
	}

	public function down()
	{
		echo "m161103_113702_add_field_in_partition_table does not support migration down.\n";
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