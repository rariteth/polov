<?php

class m161017_122740_addKeysForParams extends CDbMigration
{
	public function up()
	{
		$this->update('{{product_param_name}}', ['key' => 'color'], "name LIKE '%цвет%'");
		$this->update('{{product_param_name}}', ['key' => 'size'], "name LIKE '%размер%'");
	}

	public function down()
	{
		echo "m161017_122740_addKeysForParams does not support migration down.\n";
		return false;
	}
}