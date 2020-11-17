<?php
//Добавляеми индексы для быстрой роботы DBRule
class m010101_000018_add_url_indexes extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{news_section}}` ADD INDEX `url` (`url`)');
	  $this->execute('ALTER TABLE `{{product_partition}}` ADD INDEX `url` (`url`)');
	}

	public function down()
	{
		echo "m010101_000018_add_url_indexes does not support migration down.\n";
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