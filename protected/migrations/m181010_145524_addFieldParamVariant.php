<?php

class m181010_145524_addFieldParamVariant extends CDbMigration
{
	public function up()
	{
    $this->execute("ALTER TABLE `{{product_param_variant}}` ADD `image` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL AFTER `position`;");
	}

	public function down()
	{
		echo "m181010_145524_addFieldParamVariant does not support migration down.\n";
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