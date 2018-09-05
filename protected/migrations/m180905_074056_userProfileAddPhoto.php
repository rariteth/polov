<?php

class m180905_074056_userProfileAddPhoto extends CDbMigration
{
    protected static $table = '{{user_profile}}';

	public function safeUp()
	{
	    $this->addColumn(self::$table, 'img', 'varchar(255) NOT NULL');
	}

	public function safeDown()
	{
	    $this->dropColumn(self::$table, 'img');
	}
}