<?php

class m170907_130430_add_filter_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD `position` INT NOT NULL AFTER  `id` ;");
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD `parent` INT NOT NULL AFTER  `position` ;");
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD `show_popular` TINYINT( 1 ) NOT NULL AFTER `filter_data`");
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD `hidden` TINYINT( 1 ) NOT NULL AFTER `show_popular` ;");
	}

	public function down()
	{
		echo "m170907_130430_add_filter_field does not support migration down.\n";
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