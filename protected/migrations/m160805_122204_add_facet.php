<?php

class m160805_122204_add_facet extends CDbMigration
{
	public function up()
	{
		$this->execute('INSERT INTO `{{faceted_parameter}}` (`id`, `parameter`) VALUES (NULL, \'gift\');');
	}

	public function down()
	{
		echo "m160805_122204_add_facet does not support migration down.\n";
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