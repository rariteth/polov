<?php

class m161103_120825_payment_hint extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_payment_type}}` CHANGE  `notice`  `hint` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL ;");
	  $this->execute("ALTER TABLE  `{{order_payment_type}}` ADD  `notice` TEXT NOT NULL AFTER  `icon` ;");
	}

	public function down()
	{
		echo "m161103_120825_payment_hint does not support migration down.\n";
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