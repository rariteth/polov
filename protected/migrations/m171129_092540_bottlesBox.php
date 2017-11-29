<?php

class m171129_092540_bottlesBox extends CDbMigration
{
	public function up()
	{
	  $this->addColumn('{{product}}', 'bottles_box', 'int not null default 0');
	  $this->insert('{{text_block}}', [
	    'location' => 'product_box',
      'name' => 'Покупка ящика товара',
      'visible' => 1,
      'content' => '<div class="product-card--boxes js-mobile-spoiler is-collapsed">
  <div class="product-card--boxes-caption js-mobile-spoiler-anchor">Этот товар выгодно<br class="only-small-mobile"> покупать ящиками!</div>
  <div class="js-mobile-spoiler-body">
    <div class="product-card--boxes-content">
      <div class="column">
        <p>Количество бутылок в ящике &mdash; {{bottles_box}} шт.</p>
        <p>На один ящик скидка {{discount}}%.</p>
        <p>Больше ящиков &mdash; больше скидка.</p>
      </div>
      <div class="column">
        <p>Цена ящика<br class="only-small-mobile"> <span class="product-card--boxes-price">{{box_price_with_discount}}</span> руб.</p>
        <p>Выгода составит<br class="only-small-mobile"> <span class="product-card--boxes-price">{{box_economy}}</span> руб.</p>
      </div>
    </div>
    Чтобы получить скидку,<br class="only-small-mobile"> <span class="bb">положи в корзину более {{bottles_box}} шт этого товара</span> и&nbsp;назови оператору <span class="bb">кодовое слово: «Ящик»</span>
  </div>
</div>',
    ]);
	}

	public function down()
	{
	  $this->dropColumn('{{product}}', 'bottles_box');
	}
}