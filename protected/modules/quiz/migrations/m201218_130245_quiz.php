<?php
//bin/yiic migratemodule up quiz
class m201218_130245_quiz extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{quiz_form}}` (
        `id` int(11) NOT NULL,
        `name` varchar(255) NOT NULL,
        `phone` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL,
        `date` timestamp NOT NULL,
        `comment` text NOT NULL,
        `result` mediumtext NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	  $this->execute("ALTER TABLE `{{quiz_form}}` ADD PRIMARY KEY (`id`)");
	  $this->execute("ALTER TABLE `{{quiz_form}}` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;");
	}

	public function down()
	{
		echo "m201218_130245_quiz does not support migration down.\n";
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