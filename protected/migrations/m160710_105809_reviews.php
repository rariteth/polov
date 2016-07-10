<?php

class m160710_105809_reviews extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE {{news_img}} (
  		`id` int(10) NOT NULL AUTO_INCREMENT,
  		`parent` int(10) unsigned NOT NULL,
      `name` varchar(255) NOT NULL,
      `notice` varchar(255) NOT NULL,
      `position` varchar(10) NOT NULL,
      `type` varchar(255) NOT NULL DEFAULT 'main',
  		PRIMARY KEY (`id`),
  		KEY `parent` (`parent`)
			) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8"
		);

		//добавляем раздел обзоров
		$this->insert('{{news_section}}', ['url' => 'reviews', 'name' => 'Обзоры', 'visible' => 1]);

		//добавляем в настройки грида колонку
		$this->insert('{{settings_grid}}', ['position' => 120, 'name' => 'BNews', 'header' => 'Обзоры', 'class' => 'BProductAssignmentColumn', 'filter' => 0, 'visible' => 1]);
	}

	public function down()
	{
		echo "m160710_105809_news_img does not support migration down.\n";
		return false;
	}
}