<?php

class m201223_095608_review_rating extends CDbMigration
{
	public function up()
	{
    $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `author_email` VARCHAR (255) NOT NULL");
    $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `text_positive` TEXT NOT NULL");
    $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `text_negative` TEXT NOT NULL");
	  $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `rating` int (1) NULL");
	  $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `like` int (11) NULL");
	  $this->execute("ALTER TABLE `{{review}}` ADD COLUMN `dislike` int (11) NULL");
	}

	public function down()
	{
		echo "m201223_095608_review_rating does not support migration down.\n";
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