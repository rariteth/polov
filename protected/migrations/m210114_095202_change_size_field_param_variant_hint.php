<?php

class m210114_095202_change_size_field_param_variant_hint extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_param_variant}}` CHANGE `hint` `hint` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL");
	}

	public function down()
	{
		echo "m210114_095202_change_size_field_param_variant_hint does not support migration down.\n";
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