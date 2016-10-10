<?php

class m161010_075816_added_boy_cheaper_form extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{buy_cheaper_form}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `phone` varchar(255) NOT NULL COMMENT 'Телефон',
			  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата',
			  `notice` varchar(255) NOT NULL COMMENT 'Примечание',
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=koi8r AUTO_INCREMENT=1;");
	}

	public function down()
	{
		echo "m161010_075816_added_boy_cheaper_form does not support migration down.\n";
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