<?php
/**
 * protected/yiic migrate up --migrationPath=frontend.modules.assignment.migrations
 */
class m190802_125736_create_assignment_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{assignment}}` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `partition_id` int(10) unsigned NOT NULL,
        `primary_key` int(10) unsigned NOT NULL,
        `model` varchar(255) NOT NULL,
        `section_id` int(10) unsigned NOT NULL,
        `type_id` int(10) unsigned NOT NULL,
        `category_id` int(10) unsigned NOT NULL,
        `collection_id` int(10) unsigned NOT NULL,
        `visible` tinyint(1) NOT NULL DEFAULT '1',
        PRIMARY KEY (`id`),
        KEY `product_id` (`primary_key`),
        KEY `section_id` (`section_id`),
        KEY `category_id` (`category_id`),
        KEY `collection_id` (`collection_id`),
        KEY `type_id` (`type_id`),
        KEY `visible` (`visible`),
        KEY `idx_product_assignment_partition_id` (`partition_id`),
        KEY `partition_id` (`partition_id`),
        KEY `common` (`section_id`,`type_id`,`category_id`),
        KEY `product_id_2` (`primary_key`,`visible`)
      ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 ");
	}

	public function down()
	{
		echo "m190802_125736_create_assignment_table does not support migration down.\n";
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