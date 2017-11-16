<?php

class m171016_075246_formPartner extends CDbMigration
{
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
		$this->createTable('{{form_partner}}', [
			'id' => 'pk',
			'orgname' => 'varchar(255) not null default \'\'',
			'domain' => 'text not null default \'\'',
			'business' => 'text not null default \'\'',
			'region' => 'varchar(255) not null default \'\'',
			'name' => 'varchar(255) not null default \'\'',
			'office_position' => 'varchar(255) not null default \'\'',
			'phone' => 'varchar(255) not null default \'\'',
			'email' => 'varchar(255) not null default \'\'',
			'comment' => 'text not null default \'\'',
			'visible' => 'smallint not null default 1',
			'created_at' => 'datetime',
			'updated_at' => 'timestamp default current_timestamp on update current_timestamp',
		], 'ENGINE=InnoDB DEFAULT CHARSET=utf8');
	}

	public function safeDown()
	{
		$this->dropTable('{{form_partner}}');
	}
}