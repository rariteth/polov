<?php

class m170621_112042_wysiwyg_type_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{wysiwyg_type}}` (
			  `id` varchar(255) NOT NULL,
			  `url` varchar(255) NOT NULL,
			  `type` varchar(255) NOT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE `{{wysiwyg_type}}` ADD PRIMARY KEY (`id` , `url`)");
	}

	public function down()
	{
		echo "m170621_112042_wysiwyg_type_table does not support migration down.\n";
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