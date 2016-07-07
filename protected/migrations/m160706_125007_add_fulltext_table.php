<?php

class m160706_125007_add_fulltext_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{fulltext_search}}` (
											`id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
											`product_id` bigint(20) unsigned NOT NULL,
											`name` text NOT NULL,
											PRIMARY KEY (`id`),
											KEY `id` (`product_id`),
											FULLTEXT KEY `name` (`name`)
										) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;");
	}

	public function down()
	{
		echo "m160706_125007_add_fulltext_table does not support migration down.\n";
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