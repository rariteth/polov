<?php

class m171115_113010_formPartnerModify extends CDbMigration
{
	public function up()
	{
		$this->addColumn('{{form_partner}}', 'type', 'smallint not null default 1');
		$this->addColumn('{{form_partner}}', 'file', 'text');
	}

	public function down()
	{
		return false;
	}
}