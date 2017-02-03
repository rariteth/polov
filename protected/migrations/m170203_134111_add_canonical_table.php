<?php

class m170203_134111_add_canonical_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{seo_canonical}}` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `url_mask` varchar(255) NOT NULL,
      `regular_expression` tinyint(4) NOT NULL,
      `canonical` varchar(255) NOT NULL,
      `visible` tinyint(1) NOT NULL,
      PRIMARY KEY (`id`),
      KEY `url_mask` (`url_mask`,`visible`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8");
	}

	public function down()
	{
		echo "m170203_134111_add_canonical_table does not support migration down.\n";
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