<?php

class m170512_100204_change_facet_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{faceted_variant}} MODIFY alias VARCHAR(255) DEFAULT NULL");
		$this->execute("ALTER TABLE {{faceted_variant}} MODIFY COLUMN alias VARCHAR(255) NULL");
	}

	public function down()
	{
		echo "m170512_100204_change_facet_table does not support migration down.\n";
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