<?php
/**
 * bin/yiic migrate up  --migrationPath=frontend.modules.subscribe.migrations
 */
class m201120_114141_create_subscribe_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{subscribe}}` (
      `id` int(11) NOT NULL,
      `email` varchar(255) NOT NULL,
      `confirmed` tinyint(1) NOT NULL,
      `unsubscribed` tinyint(1) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	  $this->execute("ALTER TABLE `{{subscribe}}`
      ADD PRIMARY KEY (`id`),
      ADD UNIQUE KEY `email` (`email`);");

    $this->execute("ALTER TABLE `{{subscribe}}` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;");

    $this->execute("ALTER TABLE `{{subscribe}}` ADD `create_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `unsubscribed`, ADD INDEX (`create_at`);");
	}

	public function down()
	{
		echo "m201120_114141_create_subscribe_table does not support migration down.\n";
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