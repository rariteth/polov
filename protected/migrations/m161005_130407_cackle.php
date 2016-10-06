<?php

class m161005_130407_cackle extends CDbMigration
{
	public function up()
	{
		$this->execute("DROP TABLE {{cackle_review}}");
		$this->execute("CREATE TABLE {{cackle_review}} (
          id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
          channel VARCHAR(255) NOT NULL DEFAULT '',
          url VARCHAR(255) NOT NULL DEFAULT '',
          dignity TEXT NOT NULL,
          lack TEXT NOT NULL,
          comment TEXT NOT NULL,
          stars INT(11) NOT NULL,
          `like` INT(11) NOT NULL,
          dislike INT(11) NOT NULL,
          recommended TINYINT(1) NOT NULL,
          date DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
          author VARCHAR(255) NOT NULL DEFAULT '',
          email VARCHAR(255) NOT NULL DEFAULT '',
          avatar VARCHAR(255) NOT NULL,
          ip VARCHAR(255) NOT NULL DEFAULT '',
          status VARCHAR(255) NOT NULL,
          modified VARCHAR(255) NOT NULL,
          PRIMARY KEY (id)
          )ENGINE=InnoDB DEFAULT CHARSET=utf8;");
	}

	public function down()
	{
		echo "m161005_130407_cackle does not support migration down.\n";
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