<?php

class m160726_071300_xml_export_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{xml_export}}` (
											`id` int(11) NOT NULL AUTO_INCREMENT,
											`param` varchar(255) NOT NULL,
											`value` varchar(255) NOT NULL,
											`notice` text,
											PRIMARY KEY (`id`),
											KEY `param` (`param`)
										) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;");
	}

	public function down()
	{
		echo "m160726_071300_xml_export_table does not support migration down.\n";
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