<?php

class m161224_121444_delete_empty_images extends CDbMigration
{
	public function up()
	{
		$this->execute("UPDATE `{{news}}` SET img='' WHERE img = 'html.'");
	}

	public function down()
	{
		echo "m161224_121444_delete_empty_images does not support migration down.\n";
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