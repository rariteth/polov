<?php

class m171113_093025_noindexNotice extends CDbMigration
{
	public function up()
	{
		$this->addColumn('{{product}}', 'index_notice', 'smallint not null default 0');
	}

	public function down()
	{
		$this->dropColumn('{{product}}', 'index_notice');
	}
}