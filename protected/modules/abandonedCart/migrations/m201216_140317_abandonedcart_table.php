<?php
/**
 * bin/yiic migratemodule up abandonedCart или
 * bin/yiic migrate up  --migrationPath=frontend.modules.abandonedCart.migrations
 */
class m201216_140317_abandonedcart_table extends CDbMigration
{
	public function up()
	{
	  $this->execute('CREATE TABLE `{{abandoned_cart}}` (
      `id` int(11) NOT NULL,
      `header` varchar(255) NOT NULL,
      `text` text NOT NULL,
      `time` time NOT NULL,
      `time_show` time NOT NULL,
      `code_id` int(11) NOT NULL,
      `enabled` int(11) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;');

	  $this->execute('ALTER TABLE `{{abandoned_cart}}`  ADD PRIMARY KEY (`id`);');
    $this->execute("INSERT INTO `{{abandoned_cart}}` (`id`, `header`, `text`, `time`, `code_id`, `enabled`) VALUES (1, '', '', '00:00:00', 0, 0);");
	}

	public function down()
	{
		echo "m201216_140317_abandonedcart_table does not support migration down.\n";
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