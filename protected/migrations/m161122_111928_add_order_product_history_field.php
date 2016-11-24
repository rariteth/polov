<?php

class m161122_111928_add_order_product_history_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_product_history}}` ADD  `paritition_id` INT UNSIGNED NOT NULL AFTER  `external_id` ;");
	}

	public function down()
	{
		echo "m161122_111928_add_order_product_history_field does not support migration down.\n";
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