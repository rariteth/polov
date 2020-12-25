<?php

class m201224_105839_model_index extends CDbMigration
{
	public function up()
	{
	    $this->execute("ALTER TABLE `{{review}}` ADD INDEX (`model`, `model_id`)");
	    $this->execute("ALTER TABLE `{{review}}` ADD INDEX (`model`, `model_id`, `visible`)");
	    $this->execute("ALTER TABLE `{{review}}` ADD INDEX (`visible`)");
	}

	public function down()
	{
		echo "m201224_105839_model_index does not support migration down.\n";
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