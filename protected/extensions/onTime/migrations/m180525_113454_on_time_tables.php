<?php

class m180525_113454_on_time_tables extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{ontime_city}}` (
        `city_code` int(11) NOT NULL,
        `delivery_type_id` int(11) NOT NULL,
        `fias_code` varchar(255) NOT NULL,
        `city_name` varchar(255) NOT NULL,
        UNIQUE KEY `city_code` (`city_code`),
        KEY `delivery_type_id` (`delivery_type_id`,`fias_code`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

	  $this->execute("CREATE TABLE IF NOT EXISTS `{{ontime_pickpoint}}` (
      `code` varchar(255) NOT NULL,
      `name` varchar(255) NOT NULL,
      `city_code` int(11) NOT NULL,
      `city` varchar(255) NOT NULL,
      `work_time` varchar(255) NOT NULL,
      `address` varchar(255) NOT NULL,
      `phone` varchar(255) NOT NULL,
      `coord_x` varchar(255) NOT NULL,
      `coord_y` varchar(255) NOT NULL,
      UNIQUE KEY `code` (`code`),
      KEY `city_code` (`city_code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
	}

	public function down()
	{
		echo "m180525_113454_on_time_tables does not support migration down.\n";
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