<?php

class m161018_075626_createTableProductUnits extends CDbMigration
{
	private $data = [
		['type_id' =>	'22', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'20', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'21', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'19', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'66', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'27', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'28', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'33', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'60', 	'category' => 	'apparel',		'unit' => 'INT'],
		['type_id' =>	'6', 		'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'7', 		'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'8', 		'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'9', 		'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'10', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'11', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'12', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'13', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'18', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'76', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'78', 	'category' => 	'bikeframes',	'unit' => 'INT'],
		['type_id' =>	'72', 	'category' => 	'gloves',			'unit' => 'INT'],
		['type_id' =>	'29', 	'category' => 	'shoes',			'unit' => 'RU'],
		['type_id' =>	'40', 	'category' => 	'shoes',			'unit' => 'RU'],
		['type_id' =>	'120', 	'category' => 	'skis',				'unit' => 'cm'],
	];
	public function up()
	{
		$this->execute("
		CREATE TABLE {{product_unit}} (
  		`type_id` int(10) NOT NULL DEFAULT '0',
  		`category` varchar(255) NOT NULL DEFAULT '',
  		`unit` varchar(255) NOT NULL DEFAULT 'INT'
		) ENGINE=InnoDB DEFAULT CHARSET=utf8
		");
		$this->insertMultiple('{{product_unit}}', $this->data);
	}

	public function down()
	{
		$this->dropTable('{{product_unit}}');
	}
}