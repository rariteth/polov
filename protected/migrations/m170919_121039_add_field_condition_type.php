<?php

class m170919_121039_add_field_condition_type extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{similar}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `name` varchar(255) NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8");

		$this->execute("INSERT INTO `{{similar}}` (`id`, `name`) VALUES (1, 'Вино (по регионам)');");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{similar_item}}` (
			  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			  `boost` float NOT NULL,
			  `parent` int(10) unsigned NOT NULL,
			  `name` varchar(255) NOT NULL,
			  `parameter` varchar(255) NOT NULL,
			  `field_type` varchar(10) NOT NULL,
			  `data_type` varchar(10) NOT NULL,
			  `condition_type` varchar(10) NOT NULL DEFAULT 'should',
			  `visible` tinyint(1) NOT NULL DEFAULT '1',
			  PRIMARY KEY (`id`),
			  KEY `parent` (`parent`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE `{{similar_item}}` ADD CONSTRAINT `{{similar_item_ibfk_1}}` FOREIGN KEY (`parent`) REFERENCES `{{similar}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");

		$this->execute("INSERT INTO `{{similar_item}}` (`id`, `boost`, `parent`, `name`, `parameter`, `field_type`, `data_type`, `condition_type`, `visible`) VALUES
			(1, 0, 1, 'Цвет', 'type_id', 'assignment', 'integer', 'must', 1),
			(2, 0, 1, 'Раздел', 'section_id', 'assignment', 'integer', 'must', 1),
			(6, 4, 1, 'Район', 'district_id', 'assignment', 'integer', 'should', 1),
			(8, 3, 1, 'Регион', 'region_id', 'assignment', 'integer', 'should', 1),
			(9, 1.5, 1, 'Объем', 'volume_id', 'product', 'integer', 'should', 1),
			(10, 1.4, 1, 'Страна', 'country_id', 'assignment', 'integer', 'should', 1),
			(11, 1.2, 1, 'Бренд', 'category_id', 'assignment', 'integer', 'should', 1),
			(12, 2, 1, 'Виноград', '17', 'parameter', 'integer', 'should', 1),
			(13, 1.3, 1, 'Содержание сахара', '15', 'parameter', 'integer', 'should', 1),
			(14, 1.1, 1, 'Рейтинг', '4', 'parameter', 'integer', 'should', 1),
			(15, 1, 1, 'Крепость', '7', 'parameter', 'integer', 'should', 1),
			(16, 0.9, 1, 'Температура подачи', '10', 'parameter', 'integer', 'should', 1),
			(17, 0.8, 1, 'Глубина цвета', '12', 'parameter', 'integer', 'should', 1),
			(18, 0.7, 1, 'Тело/Насыщенность', '13', 'parameter', 'integer', 'should', 1),
			(19, 0.6, 1, 'Вкус', '5', 'parameter', 'integer', 'should', 1),
			(20, 0.5, 1, 'Подходит к', '6', 'parameter', 'integer', 'should', 1),
			(21, 2.5, 1, 'Цена', 'price', 'product', 'float', 'should', 1)");
	}

	public function down()
	{
		echo "m170919_121039_add_field_condition_type does not support migration down.\n";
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