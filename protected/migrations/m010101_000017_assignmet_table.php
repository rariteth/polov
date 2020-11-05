<?php
Yii::import('backend.modules.product.modules.text.migrations.*');

class m010101_000017_assignmet_table extends CDbMigration
{
	public function up()
	{
    $this->execute("CREATE TABLE `{{assignment}}` (
        `id` bigint(20) UNSIGNED NOT NULL,
        `partition_id` int(10) UNSIGNED NOT NULL,
        `primary_key` int(10) UNSIGNED NOT NULL,
        `model` varchar(255) NOT NULL,
        `section_id` int(10) UNSIGNED NOT NULL,
        `type_id` int(10) UNSIGNED NOT NULL,
        `category_id` int(10) UNSIGNED NOT NULL,
        `collection_id` int(10) UNSIGNED NOT NULL,
        `visible` tinyint(1) NOT NULL DEFAULT '1'
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("CREATE TABLE `{{menu_assignment}}` (
        `id` int(10) UNSIGNED NOT NULL,
        `position` int(11) NOT NULL,
        `name` varchar(255) NOT NULL,
        `description` text NOT NULL,
        `json_data` mediumtext NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
      ");


	}

	public function down()
	{
		echo "m010101_000017_assignmet_table does not support migration down.\n";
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