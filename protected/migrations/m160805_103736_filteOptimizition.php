<?php

class m160805_103736_filteOptimizition extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_search}}` ADD INDEX  `product_param` (  `product_id` ,  `param_id` )");
	}

	public function down()
	{
		echo "m160805_103736_filteOptimizition does not support migration down.\n";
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