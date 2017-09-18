<?php

class m170914_134134_add_foreign_key extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{url_menu_item}}` ADD FOREIGN KEY (  `parent` ) REFERENCES `{{url_menu}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
	}

	public function down()
	{
		echo "m170914_134134_add_foreign_key does not support migration down.\n";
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