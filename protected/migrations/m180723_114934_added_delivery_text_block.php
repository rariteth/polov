<?php

class m180723_114934_added_delivery_text_block extends CDbMigration
{
	public function up()
	{
    $this->execute('INSERT INTO `{{text_block}}` (`id`, `location`, `name`, `position`, `url`, `visible`, `content`, `img`, `auto_created`) VALUES (NULL, \'delivery_and_payment_in_card\', \'Текст доставки и оплаты в карточке\', \'0\', \'\', \'1\', \'          <div class="product-card--row product-card--row_delivery-and-payment">
            <div class="product-card--group">
              <div class="product-card--delivery">
                <div class="product-card--delivery-caption">
                  Доставка
                </div>
                <div class="product-card--delivery-content">
                  <div class="product-card--delivery-group">
                    <div class="product-card--delivery-subcaption">Москва</div>
                    <p>
                      500 рублей,<br>
                      при заказе от 15 000 руб &mdash;
                      бесплатно
                    </p>
                  </div>
                  <div class="product-card--delivery-group">
                    <div class="product-card--delivery-subcaption">Регионы РФ</div>
                    <p>
                      Транспортной компанией ТК ПЭК, СДЭК, ЖелДорЭкспедиция, Энергия
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <div class="product-card--group">
              <div class="product-card--payment">
                <div class="product-card--payment-caption">
                  Оплата
                </div>
                <div class="product-card--payment-content">
                  <ul class="product-card--payment-variants">
                    <li>Банковской картой <span>(Visa, MasterCard, Maestro)</span></li>
                    <li>Наличными</li>
                    <li>Банковский перевод</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        \', \'\', \'\')');
	}

	public function down()
	{
		echo "m180723_114934_added_delivery_text_block does not support migration down.\n";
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