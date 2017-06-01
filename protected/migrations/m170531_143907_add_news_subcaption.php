<?php

class m170531_143907_add_news_subcaption extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{news}}` ADD `subcaption` VARCHAR( 1024 ) NOT NULL AFTER `name`");
	}

	public function down()
	{
		echo "m170531_143907_add_news_subcaption does not support migration down.\n";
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