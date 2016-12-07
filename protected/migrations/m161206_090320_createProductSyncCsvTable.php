<?php

class m161206_090320_createProductSyncCsvTable extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS {{product_sync_csv}} (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `file` varchar(255) NOT NULL,
      `status` int(10) unsigned NOT NULL DEFAULT '1',
      `status_comment` VARCHAR (255) NOT NULL,
      `total_items` INT (11) NOT NULL DEFAULT 0,
      `process_item` INT (11) NOT NULL DEFAULT 0,
      `last_update_time` DATETIME NOT NULL,
      `used_memory` VARCHAR (255),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("
			CREATE TABLE IF NOT EXISTS {{product_sync_csv_message}} (
				`id` INT (10) UNSIGNED NOT NULL AUTO_INCREMENT,
				`sync_id` INT (10) UNSIGNED NOT NULL,
				`text` TEXT,
				PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8
		");
	}

	public function down()
	{
		$this->dropTable('{{product_sync_csv}}');
		$this->dropTable('{{product_sync_csv_message}}');

		return true;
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