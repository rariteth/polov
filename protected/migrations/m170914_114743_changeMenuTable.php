<?php

class m170914_114743_changeMenuTable extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{url_menu}}` CHANGE  `type_id`  `pattern` VARCHAR( 255 ) NOT NULL");
		$this->execute("ALTER TABLE  `{{url_menu}}` ADD  `regular_expression` TINYINT( 1 ) NOT NULL AFTER  `name`");
		$this->execute("CREATE TABLE IF NOT EXISTS `{{url_menu_item}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `parent` int(10) unsigned NOT NULL,
			  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
			  `url` varchar(255) CHARACTER SET utf8 NOT NULL,
			  `visible` tinyint(1) NOT NULL,
			  PRIMARY KEY (`id`),
			  KEY `parent` (`parent`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;
			");
	}

	public function down()
	{
		echo "m170914_114743_changeMenuTable does not support migration down.\n";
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