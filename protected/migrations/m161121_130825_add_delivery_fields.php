<?php

class m161121_130825_add_delivery_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{order_delivery_type_item}}` ADD COLUMN `assignment_id` INT(11) UNSIGNED NOT NULL');
    $this->execute('ALTER TABLE `{{order_delivery_type_item}}` ADD COLUMN `priority` INT(11) UNSIGNED NOT NULL');
    $this->execute('ALTER TABLE `{{order_delivery_type_item}}` ADD COLUMN `free_limit` DECIMAL(10.2) NOT NULL');
	  $this->execute('ALTER TABLE `{{order_delivery_type_item}}` ADD COLUMN `delivery_price` DECIMAL(10.2) NOT NULL');
	}

	public function down()
	{
		echo "m161121_130825_add_delivery_fields does not support migration down.\n";

		return true;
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