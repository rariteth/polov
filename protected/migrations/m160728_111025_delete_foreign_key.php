<?php

class m160728_111025_delete_foreign_key extends CDbMigration
{
	public function up()
	{
		$this->execute('ALTER TABLE `{{order_delivery}}` DROP FOREIGN KEY  `sportiv_order_delivery_ibfk_3` ;');
	}

	public function down()
	{
		echo "m160728_111025_delete_foreign_key does not support migration down.\n";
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