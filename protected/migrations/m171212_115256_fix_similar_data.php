<?php

class m171212_115256_fix_similar_data extends CDbMigration
{
	public function up()
	{
		$this->execute("UPDATE {{similar_item}} SET value = CONCAT('[{\"value\":\"', value, '\"}]') WHERE value != ''");
	}

	public function down()
	{
		echo "m171212_115256_fix_similar_data does not support migration down.\n";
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