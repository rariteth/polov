<?php
/**
 * bin/yiic migrate up  --migrationPath=frontend.modules.project.migrations
 *
 * Class m201118_082913_project_tables
 */
class m201118_082913_project_tables extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{project}}` (
        `id` int(11) NOT NULL,
        `position` int(11) NOT NULL,
        `date` date NOT NULL,
        `name` varchar(255) NOT NULL,
        `url` varchar(255) NOT NULL,
        `description` mediumtext NOT NULL,
        `content` mediumtext NOT NULL,        
        `visible` tinyint(1) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("ALTER TABLE `{{project}}`
        ADD PRIMARY KEY (`id`);");

    $this->execute("ALTER TABLE `{{project}}`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;");

    $this->execute("CREATE TABLE `{{project_img}}` (
      `id` int(10) NOT NULL,
      `parent` int(10) UNSIGNED NOT NULL,
      `name` varchar(255) NOT NULL,
      `notice` varchar(255) NOT NULL,
      `position` int(11) NOT NULL,
      `type` varchar(255) NOT NULL DEFAULT 'main',
      `filter` text NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("ALTER TABLE `{{project_img}}` ADD PRIMARY KEY (`id`), ADD KEY `parent` (`parent`);");
    $this->execute("ALTER TABLE `{{project_img}}`  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;");
	}

	public function down()
	{
		echo "m201118_082913_project_tables does not support migration down.\n";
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