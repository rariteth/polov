<?php
class m010101_000009_dir_data extends CDbMigration
{
	public function up()
	{
    $this->execute("INSERT INTO `{{order_payment_type}}` (`id`, `name`, `position`, `notice`, `visible`) VALUES
      (1, 'Оплата наличными', 0, NULL, 1),
      (2, 'Безналичный платеж', 0, NULL, 1),
      (3, 'Электронные деньги', 0, NULL, 1)");

    $this->execute("INSERT INTO `{{order_delivery_type}}` (`id`, `name`, `position`, `notice`, `visible`) VALUES
      (1, 'Самовывоз со склада в москве', 10, NULL, 1),
      (2, 'Доставка г. Москва', 20, NULL, 1),
      (3, 'Доставка Московская область', 30, NULL, 1),
      (4, 'Доставка в регионы РФ', 20, NULL, 1)
     ");

    $this->execute("INSERT INTO `{{order_status}}` (`id`, `name`, `sysname`, `visible`) VALUES
      (1, 'Новый', 'new', 1),
      (2, 'Обработан менеджером', 'confirmed', 1),
      (3, 'Ожидает оплаты', 'wait_payment', 1),
      (4, 'Оплачен', 'paid', 1),
      (5, 'Доставлен', 'delivered', 1),
      (6, 'Отменен', 'canceled', 1)");
	}

	public function down()
	{
		echo "m010101_000009_dir_data not support migration down.\n";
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