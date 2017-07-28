<?php

class m150821_125633_score_tables extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{user_score_event}}` (
				`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `name` varchar(255) NOT NULL COMMENT 'Название',
			  `scores` int(11) NOT NULL COMMENT 'Очки',
			  `description` varchar(255) NOT NULL,
			  `visible` tinyint(1) NOT NULL COMMENT 'Вид',
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8");

		$this->execute("INSERT INTO `{{user_score_event}}` (`id`, `name`, `scores`, `description`, `visible`) VALUES
			(1, 'Пользователь привел друга', 100, 'Первый заказ №{orderId} по ссылке от друга оплачен и доставлен', 1),
			(2, 'Пользователь пришел по ссылке друга', 50, 'Первый заказ друга №{orderId} оплачен и доставлен', 1),
			(3, 'Ручное корректирование', 0, '', 1);	");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{user_score}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `user_score_event_id` int(10) unsigned NOT NULL COMMENT 'Событие',
			  `user_id` int(10) unsigned NOT NULL COMMENT 'Пользователь',
			  `scores` int(11) NOT NULL COMMENT 'Баллы',
			  `description` varchar(255) NOT NULL COMMENT 'Описание',
			  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата',
			  PRIMARY KEY (`id`),
			  KEY `user_score_event_id` (`user_score_event_id`),
			  KEY `user_id` (`user_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE `{{user_score}}`
		  ADD CONSTRAINT `{{user_score_ibfk_3}}` FOREIGN KEY (`user_id`) REFERENCES `{{user}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
		  ADD CONSTRAINT `{{user_score_ibfk_1}}` FOREIGN KEY (`user_score_event_id`) REFERENCES `{{user_score_event}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");
	}

	public function down()
	{
		echo "m150821_125633_score_tables does not support migration down.\n";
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