<?php

class m161224_115356_addSettingSpecPricePopup extends CDbMigration
{
	public function up()
	{
		$this->insert('{{settings}}', [
			'param' => 'SpecPricePopup',
			'value' => 'N',
			'notice' => 'Показывать попап "купить дешевле" на товарах со спец ценой со среды по пятницу (Y - ДА / N - НЕТ)'
		]);
	}

	public function down()
	{
		echo "m161224_115356_addSettingSpecPricePopup does not support migration down.\n";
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