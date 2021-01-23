<?php

class m210119_134227_add_backup_price_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD COLUMN `price_without_discount` DECIMAL(10,2) NOT  NULL AFTER `price_old`");
	  $this->execute("ALTER TABLE `{{product}}` ADD COLUMN `price_old_without_discount` DECIMAL(10,2) NOT  NULL AFTER `price_without_discount`");
	  $this->execute("ALTER TABLE `{{product}}` ADD COLUMN `discount_id` INT(11) NOT  NULL AFTER `price_old_without_discount`");
    $this->execute("ALTER TABLE `{{product}}` ADD COLUMN `discount_percent` DECIMAL (5,2) NOT  NULL AFTER `discount_id`");
    $this->execute("ALTER TABLE `{{product}}` ADD INDEX (`discount_id`)");

    $this->execute("ALTER TABLE `{{product_offer}}` ADD COLUMN `price_without_discount` DECIMAL(10,2) NOT  NULL AFTER `price_old`");
    $this->execute("ALTER TABLE `{{product_offer}}` ADD COLUMN `price_old_without_discount` DECIMAL(10,2) NOT  NULL AFTER `price_without_discount`");
    $this->execute("ALTER TABLE `{{product_offer}}` ADD COLUMN `discount_id` INT(11) NOT  NULL AFTER `price_old_without_discount`");
    $this->execute("ALTER TABLE `{{product_offer}}` ADD COLUMN `discount_percent` DECIMAL (5,2) NOT  NULL AFTER `discount_id`");
    $this->execute("ALTER TABLE `{{product_offer}}` ADD INDEX (`discount_id`)");
	}

	public function down()
	{
		echo "m210119_134227_add_backup_price_fields does not support migration down.\n";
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