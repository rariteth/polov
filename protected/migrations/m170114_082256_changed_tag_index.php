<?php

class m170114_082256_changed_tag_index extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{tag_item}}` DROP INDEX  `item_id` , ADD UNIQUE  `item_id` (  `item_id` ,  `tag_id` ,  `group` )");
	}

	public function down()
	{
		echo "m170114_082256_changed_tag_index does not support migration down.\n";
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