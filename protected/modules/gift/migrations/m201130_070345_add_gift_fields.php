<?php

class m201130_070345_add_gift_fields extends CDbMigration
{
	public function up()
	{
    if( !$this->dbConnection->schema->getTable('product')->getColumn('has_gift'))
    {

      $this->execute("ALTER TABLE `{{product}}` ADD `has_gift` int(1) NOT NULL default '0';");
    }
	}

	public function down()
	{
		echo "m201130_070345_add_gift_fields does not support migration down.\n";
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