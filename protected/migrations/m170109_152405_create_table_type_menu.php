<?php

class m170109_152405_create_table_type_menu extends CDbMigration
{
	public function up()
	{
	  $this->execute('CREATE TABLE IF NOT EXISTS `{{product_type_menu}}` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `url` varchar(255) NOT NULL,
      `position` int(11) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1');

    $this->execute('ALTER TABLE `{{product_type_menu}}` ADD `product_id` INT UNSIGNED NOT NULL AFTER `id`, ADD INDEX (  `product_id` )');

    $this->execute('ALTER TABLE  `{{product_type_menu}}` CHANGE  `product_id`  `type_id` INT( 10 ) UNSIGNED NOT NULL');
	}

	public function down()
	{
		echo "m170109_152405_create_table_type_menu does not support migration down.\n";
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