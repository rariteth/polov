<?php

class m160811_131850_add_text_block extends CDbMigration
{
	public function up()
	{
		$this->execute('INSERT INTO `{{text_block}}` (`id`, `location`, `name`, `position`, `url`, `visible`, `content`, `img`, `auto_created`) VALUES (15, \'fake_popup_text\', \'Текст в попапе быстрого заказа (для фиктивных)\', 0, \'\', 1, \'<p>Эта модель оставалась в небольшом количестве.</p><p>Оставьте ваши контакты: мы подтвердим заказ или предложим альтернативу + приятный бонус</p>\', \'\', 0);');
	}

	public function down()
	{
		echo "m160811_131850_add_text_block does not support migration down.\n";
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