<?php

class m170512_094734_add_field_in_faceted_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{faceted_variant}} ADD position INT NOT NULL;");
	}

	public function down()
	{
		echo "m170512_094734_add_field_in_faceted_table does not support migration down.\n";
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