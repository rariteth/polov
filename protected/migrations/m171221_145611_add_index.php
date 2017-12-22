<?php

class m171221_145611_add_index extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{product}} ADD INDEX articul (articul)");
	}

	public function down()
	{
		echo "m171221_145611_add_index does not support migration down.\n";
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