<?php

class m160808_062321_add_text_block_404 extends CDbMigration
{
	public function up()
	{
		$this->execute("INSERT INTO `{{text_block}}` (`id`, `location`, `name`, `position`, `url`, `visible`, `content`, `img`, `auto_created`) VALUES (13, '404', 'Текст на странице 404-й ошибки', 0, '', 1, '      Страница отсутствует<br />\r\n      или была удалена', '', 0)");
	}

	public function down()
	{
		echo "m160808_062321_add_text_block_404 does not support migration down.\n";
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