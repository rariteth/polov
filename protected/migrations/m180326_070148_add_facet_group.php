<?php

class m180326_070148_add_facet_group extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{faceted_group}}` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL COMMENT 'Название',
        `group` varchar(255) NOT NULL COMMENT 'Группа',
        `visible` tinyint(1) NOT NULL COMMENT 'Вид',
        PRIMARY KEY (`id`)
      ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;
    ");

	  $this->execute("INSERT INTO `{{faceted_group}}` (`id`, `name`, `group`, `visible`) VALUES
      (2, 'Бренды', 'category', 1),
      (3, 'Теги', 'tag', 1);");
	}

	public function down()
	{
		echo "m180326_070148_add_facet_group does not support migration down.\n";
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