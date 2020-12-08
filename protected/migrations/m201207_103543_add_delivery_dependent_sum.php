<?php

class m201207_103543_add_delivery_dependent_sum extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{order_delivery_type}}` ADD `price_dependent_sum` int(1) NOT NULL AFTER `retailcrm_code`');
	  $this->execute('ALTER TABLE `{{order_delivery_type}}` ADD `price_dependent_sum_data` MEDIUMTEXT NOT NULL AFTER `retailcrm_code`');
	}

	public function down()
	{
		echo "m201207_103543_add_delivery_dependent_sum does not support migration down.\n";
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