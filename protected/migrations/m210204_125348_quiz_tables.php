<?php

class m210204_125348_quiz_tables extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{quiz}}` ( `id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `description` TEXT NOT NULL , `active` TINYINT(1) NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;");
	  $this->execute("CREATE TABLE `{{quiz_question}}` ( `id` INT NOT NULL AUTO_INCREMENT , `quiz_id` INT NOT NULL , `position` INT NOT NULL , `text` TEXT NOT NULL , `type` INT NOT NULL , `css_style` VARCHAR(255) NOT NULL , `answers` MEDIUMTEXT NOT NULL , `filter_element` VARCHAR(255) NOT NULL, PRIMARY KEY (`id`)) ENGINE = InnoDB;");
	}

	public function down()
	{
		echo "m210204_125348_quiz_tables does not support migration down.\n";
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