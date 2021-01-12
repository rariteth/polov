<?php

class m210111_123421_discount_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{discount}}` (
        `id` int(11) NOT NULL,
        `notice` text NOT NULL,
        `discount_percent` DECIMAL(5,2) NOT NULL,
        `active` tinyint(1) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("ALTER TABLE `{{discount}}`
      ADD PRIMARY KEY (`id`),
      ADD KEY `active` (`active`)
      ;");

    $this->execute("ALTER TABLE `{{discount}}`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT");
	}

	public function down()
	{
		echo "m210111_123421_discount_table does not support migration down.\n";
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