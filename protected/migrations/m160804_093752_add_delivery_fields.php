<?php

class m160804_093752_add_delivery_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product_partition}}` ADD  `text_delivery_card` TEXT NOT NULL AFTER  `notice` ;");
		$this->execute("ALTER TABLE  `{{product_partition}}` ADD  `text_delivery_list` TEXT NOT NULL AFTER  `text_delivery_card` ;");
	}

	public function down()
	{
		echo "m160804_093752_add_delivery_fields does not support migration down.\n";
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