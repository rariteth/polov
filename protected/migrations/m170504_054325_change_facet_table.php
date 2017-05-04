<?php

class m170504_054325_change_facet_table extends CDbMigration
{
	public function up()
	{
    $this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `alias` VARCHAR( 255 ) NULL");
    $this->execute("UPDATE `{{faceted_parameter}}` SET `alias` = NULL WHERE 1");
    $this->execute("ALTER TABLE `{{faceted_parameter}}` ADD UNIQUE (`alias`)");
	}

	public function down()
	{
		echo "m170504_054325_change_facet_table does not support migration down.\n";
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