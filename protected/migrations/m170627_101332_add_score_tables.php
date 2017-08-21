<?php

class m170627_101332_add_score_tables extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{user_score_event}}` (
				`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `name` varchar(255) NOT NULL COMMENT 'Название',
			  `score` int(11) NOT NULL COMMENT 'Очки',
			  `description` varchar(255) NOT NULL,
			  `visible` tinyint(1) NOT NULL COMMENT 'Вид',
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7");

		$this->execute("INSERT INTO `{{user_score_event}}` (`id`, `name`, `score`, `description`, `visible`) VALUES
			(1, 'Баллы за заказ', 0, 'Баллы за заказ №{orderId}', 1),
			(2, 'Списание в счет оплаты заказа', 0, 'Списание в счет оплаты заказа №{orderId}', 1),
			(3, 'Возврат за отмену заказа', 0, 'Возврат за отмену заказа №{orderId}', 1),
			(4, 'Отмена начисления', 0, 'Отмена начисления из-за отмены заказа №{orderId}', 1),
			(5, 'Сгорание баллов', 0, 'Сгорание баллов из-за неиспользования', 1),
			(6, 'Корректировка менеджером', 0, 'Менеджер #{mangerId} произвел корректировку', 1)");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{user_score}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `user_score_event_id` int(10) unsigned NOT NULL COMMENT 'Событие',
			  `event_data` varchar(255) NOT NULL,
			  `user_id` int(10) unsigned NOT NULL COMMENT 'Пользователь',
			  `score` int(11) NOT NULL COMMENT 'Баллы',
			  `description` varchar(255) NOT NULL COMMENT 'Описание',
			  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата',
			  `last_date` date NOT NULL,
			  PRIMARY KEY (`id`),
			  KEY `user_score_event_id` (`user_score_event_id`),
			  KEY `user_id` (`user_id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8;");

		$this->execute("ALTER TABLE `{{user_score}}`
  		ADD CONSTRAINT `{{user_score_ibfk_1}}` FOREIGN KEY (`user_score_event_id`) REFERENCES `{{user_score_event}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  		ADD CONSTRAINT `{{user_score_ibfk_3}}` FOREIGN KEY (`user_id`) REFERENCES `{{user}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
		");
	}

	public function down()
	{
		echo "m170627_101332_add_score_tables does not support migration down.\n";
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