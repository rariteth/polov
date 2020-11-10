<?php
/**
 * protected/yiic migrate up --migrationPath=frontend.modules.viewCounter.migrations
 */
class m201110_083412_view_counter_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{view_counter}}` (
      `id` int(10) UNSIGNED NOT NULL,
      `model` varchar(255) NOT NULL,
      `primary_key` int(11) NOT NULL,
      `amount` int(11) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

    $this->execute("ALTER TABLE `{{view_counter}}`  ADD PRIMARY KEY (`id`)");

	  $this->execute("ALTER TABLE `{{view_counter}}` MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT");
	}

	public function down()
	{
		echo "m201110_083412_view_counter_table does not support migration down.\n";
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