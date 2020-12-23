<?php

class m201222_124623_review extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{review}}` ( `id` INT NOT NULL AUTO_INCREMENT , `author_name` VARCHAR(255) NOT NULL , `date_time` DATETIME NOT NULL , `text` MEDIUMTEXT NOT NULL , `model` VARCHAR(255) NOT NULL , `model_id` VARCHAR(255) NOT NULL , `url` VARCHAR(255) NOT NULL , `properties` MEDIUMTEXT NOT NULL COMMENT 'JSON' , `visible` TINYINT(1) NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;");
	}

	public function down()
	{
		echo "m201222_124623_review does not support migration down.\n";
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