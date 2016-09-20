<?php

class m160920_065408_add_group_partition extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_group}}` ADD `partition_id` INT NOT NULL AFTER `id`");
		$this->execute("ALTER TABLE `{{association}}` ADD `position` INT NOT NULL AFTER `dst_id`");
		$this->execute("ALTER TABLE `{{sportiv_association}}` DROP PRIMARY KEY , ADD UNIQUE (`src` ,`src_id` ,`dst` ,`dst_id`)");
		$this->execute("ALTER TABLE `{{association}}` ADD `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST");
		$this->execute("ALTER TABLE `{{product_group}}` ADD `alt_name` VARCHAR( 255 ) NOT NULL AFTER `name`");
		$this->execute("ALTER TABLE `{{product_group}}` ADD `url` VARCHAR( 255 ) NOT NULL AFTER `alt_name`");
	}

	public function down()
	{
		echo "m160920_065408_add_group_partition does not support migration down.\n";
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