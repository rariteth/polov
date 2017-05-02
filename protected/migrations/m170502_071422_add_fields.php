<?php

class m170502_071422_add_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `alias` VARCHAR( 255 ) NOT NULL");
	  $this->execute("ALTER TABLE  `{{product_param_variant}}` ADD  `alias` VARCHAR( 255 ) NOT NULL AFTER  `position`");
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{faceted_variant}}` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `parameter` varchar(255) NOT NULL,
      `variant` varchar(255) NOT NULL,
      `alias` varchar(255) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
	}

	public function down()
	{
		echo "m170502_071422_add_fields does not support migration down.\n";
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