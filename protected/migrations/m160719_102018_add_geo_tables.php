<?php

class m160719_102018_add_geo_tables extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{geoip}}` (
			  `id` int(11) NOT NULL,
			  `country_id` varchar(255) NOT NULL,
			  `federal_district_id` varchar(255) NOT NULL,
			  `region_id` varchar(255) NOT NULL,
			  `visible` int(11) NOT NULL,
			  `show_default` tinyint(1) NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{geoip_city}}` (
			  `id` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{geoip_country}}` (
		  `id` varchar(2) NOT NULL,
		  `name` varchar(255) NOT NULL,
		  PRIMARY KEY (`id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{geoip_federal_district}}` (
			  `id` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{geoip_region}}` (
			  `id` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
	}

	public function down()
	{
		echo "m160719_102018_add_geo_tables does not support migration down.\n";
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