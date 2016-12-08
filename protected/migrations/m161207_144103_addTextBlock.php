<?php

class m161207_144103_addTextBlock extends CDbMigration
{
	public function up()
	{
	  $this->execute("INSERT INTO `sportiv_text_block` (`id`, `location`, `name`, `position`, `url`, `visible`, `content`, `img`, `auto_created`) VALUES 
      (200, 'errorPromoCode', '404 с промо кодом', 0, '', 1, '<div class=\"m20\">\r\n<div class=\"s24 ll\">Не нашли нужную страницу? Не расстраивайтесь!<br />\r\nПримите от нас небольшой подарок &minus;</div>\r\n\r\n<div class=\"s50 uppercase\">скидку на покупку!</div>\r\n</div>\r\n\r\n<div class=\"s24 green ll m10\">Промокод на получение скидки</div>\r\n\r\n<div class=\"group m30\">\r\n<div class=\"promocode\"><span>ER404-17</span></div>\r\n\r\n<div class=\"promocode-note\">Срок действия до 31.08.16 включительно,<br />\r\nне распространяется на некоторые товары<br />\r\nв период акций</div>\r\n</div>\r\n\r\n<div class=\"s18 ll m35 no-print\">Введите его в специальное окно при оформлении заказа или<br />\r\n<a class=\"js-print\" href=\"#\">распечатайте страницу</a> и предъявите в нашем <a href=\"{contactUrl}\" target=\"_blank\">офлайн-магазине</a></div>\r\n', '', 0)
    ");
	}

	public function down()
	{
		echo "m161207_144103_addTextBlock does not support migration down.\n";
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