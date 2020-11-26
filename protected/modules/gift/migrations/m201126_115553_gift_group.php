<?php
/**
 * bin/yiic migrate up  --migrationPath=frontend.modules.gift.migrations
 */
class m201126_115553_gift_group extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{gift_group}}` ( 
        `id` INT NOT NULL AUTO_INCREMENT , 
        `name` VARCHAR(255) NOT NULL , 
        `description` TEXT NOT NULL , 
        `min_order_sum` DECIMAL(10,2) NOT NULL , 
        `visible` TINYINT(1) NOT NULL , 
        PRIMARY KEY (`id`)) ENGINE = InnoDB;");
	}

	public function down()
	{
		echo "m201126_115553_gift_group does not support migration down.\n";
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