<?php

class m210111_125022_discount_period extends CDbMigration
{
	public function up()
	{
    $this->execute("CREATE TABLE `{{discount_period}}` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `parent_id` int(11) NOT NULL,
      `position` int(11) NOT NULL DEFAULT '10',
      `name` varchar(255) NOT NULL,
      `date_from` datetime NOT NULL,
      `date_to` datetime NOT NULL,
      PRIMARY KEY (`id`),
      KEY `postition` (`position`),
      KEY `parent_id` (`parent_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("ALTER TABLE `{{discount_period}}` ADD CONSTRAINT `discount_period_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `{{discount}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");

	}

	public function down()
	{
		echo "m210111_125022_discount_period does not support migration down.\n";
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