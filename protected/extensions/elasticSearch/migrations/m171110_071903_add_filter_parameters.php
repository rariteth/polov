<?php
/**
 * Команда миграции:
 * protected/yiic migrate up --migrationPath=frontend.extensions.elasticSearch.migrations
 */

class m171110_071903_add_filter_parameters extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `use_custom_items` TINYINT NOT NULL DEFAULT  '0' AFTER  `eval_code`");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `default_value` VARCHAR( 10 ) NOT NULL AFTER `use_custom_items`");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `show_one` TINYINT( 1 ) NOT NULL");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `notice` TEXT NOT NULL");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `slider_step` INT NOT NULL DEFAULT '1'");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `slider_border_range` INT NOT NULL");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `empty_missing` TINYINT( 1 ) NOT NULL AFTER  `slider_border_range`");
	}

	public function down()
	{
		echo "m171110_071903_add_filter_parameters does not support migration down.\n";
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