<?php

class m240112_151039_AddFielsTableReview extends CDbMigration
{
	public function up()
	{
    $this->execute("ALTER TABLE `{{review}}` ADD `regular_url` VARCHAR( 255 ) NOT NULL AFTER `dislike` ,
ADD `regular_expression` TINYINT( 1 ) NOT NULL AFTER `regular_url`;");
	}

	public function down()
	{
		echo "m240112_151039_AddFielsTableReview does not support migration down.\n";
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