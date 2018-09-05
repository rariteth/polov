<?php

class m180905_080810_userProfileAddPosition extends CDbMigration
{
    protected static $table = '{{user_profile}}';

    public function safeUp()
    {
        $this->addColumn(self::$table, 'position', 'varchar(255) NOT NULL');
    }

    public function safeDown()
    {
        $this->dropColumn(self::$table, 'position');
    }
}