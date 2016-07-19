<?php

class m160710_130237_video extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE {{product_video}} (
			  `id` int(10) NOT NULL AUTO_INCREMENT,
			  `parent` int(10) unsigned NOT NULL,
			  `position` varchar(10) NOT NULL DEFAULT 500,
			  `type` varchar(255) NOT NULL DEFAULT 'large',
			  `name` varchar(255) NOT NULL,
			  `notice` TEXT NOT NULL,
			  `video` TEXT NOT NULL,
			  PRIMARY KEY (`id`),
			  KEY `parent` (`parent`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8"
		);
	}

	public function down()
	{
		$this->dropTable('{{product_video}}');
	}
}