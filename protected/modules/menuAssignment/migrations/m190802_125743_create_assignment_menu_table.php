<?php
/**
 * protected/yiic migrate up --migrationPath=frontend.modules.menuAssignment.migrations
 */
class m190802_125743_create_assignment_menu_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{menu_assignment}}` (
        `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
        `position` int(11) NOT NULL,
        `name` varchar(255) NOT NULL,
        `description` text NOT NULL,
        `json_data` mediumtext NOT NULL,
        PRIMARY KEY (`id`)
      ) ENGINE=InnoDB  DEFAULT CHARSET=utf8
      ");
	}

	public function down()
	{
		echo "m190802_125743_create_assignment_menu_table does not support migration down.\n";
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