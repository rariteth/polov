<?php

class m170726_093326_availableForOrder extends CDbMigration
{
	public function up()
	{
		$this->addColumn('{{product}}', 'available_for_order', 'int default 0 after `dump`');
	}

	public function down()
	{
		$this->dropColumn('{{product}}', 'available_for_order');
	}
}