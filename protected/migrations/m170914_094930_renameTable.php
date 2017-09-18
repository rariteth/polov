<?php

class m170914_094930_renameTable extends CDbMigration
{
	public function up()
	{
		$this->execute("RENAME TABLE `{{product_type_menu}}` TO `{{url_menu}}`");
	}

	public function down()
	{
		echo "m170914_094930_renameTable does not support migration down.\n";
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