<?php

class m170114_114720_added_text_block_type_fileter_hint extends CDbMigration
{
	public function up()
	{
	  $this->execute("INSERT INTO `{{text_block}}` (`location`, `name`, `position`, `url`, `visible`, `content`, `img`, `auto_created`) VALUES ('filter_type_hint', 'Подсказка в фильтре Тип', 0, '', 1, '', '', 0)");
	}

	public function down()
	{
		echo "m170114_114720_added_text_block_type_fileter_hint does not support migration down.\n";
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