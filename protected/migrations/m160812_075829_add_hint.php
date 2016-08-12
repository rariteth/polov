<?php

class m160812_075829_add_hint extends CDbMigration
{
	public function up()
	{
		$this->execute("INSERT INTO `{{hint}}` (`id`, `model`, `attribute`, `content`, `popup`) VALUES (null, 'BInfo', 'content', 'Для вывода продуктов нужно вставить выражение: {products:id продуктов через запятую} или {productGroups:id групп продуктов через запятую}. Пример: {products:1,2,4} или {productGroups:1,2}', 0)");
	}

	public function down()
	{
		echo "m160812_075829_add_hint does not support migration down.\n";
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