<?php

class m161215_115945_commands extends CDbMigration
{
	public function up()
	{
		$this->dropTable('{{product_sync_csv_message}}');
		$this->dropTable('{{product_sync_csv}}');

		$this->execute("CREATE TABLE IF NOT EXISTS {{command}} (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` VARCHAR (255) NOT NULL,
      `handler` VARCHAR (255) NOT NULL,
      `status` SMALLINT NOT NULL DEFAULT 1,
      `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated` DATETIME NOT NULL,
      `log` TEXT,
      `params` TEXT,
      `used_memory` VARCHAR (255),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
	}

	public function down()
	{
		echo "m161215_115945_commands does not support migration down.\n";
		return false;
	}
}