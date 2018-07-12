<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var Product $product
 * @var argilla\ext\onTime\DeliveryInformation $deliveryInformation
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="product-card--caption">
    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1'))?>
  </div>

  <div class="wrapper">
    <div class="product-card--article">Арт. <?php echo $model->getArticul(); ?></div>

    <div class="attention-block">
      <div class="attention-block--content">
        Компания Обойма – официальный партнер Marburg. Лучшие условия поставки, склад в Москве.
      </div>
    </div>

    <div class="product-card--content">
      <div class="product-card--gallery-column">
        <?php $this->renderPartial('one/_gallery', $_data_)?>
        <?php /*
        <?php if( $model->action ) { ?>
          <span class="icon icon_discount" title="Акция"></span>
        <?php } ?>
        <?php if( $model->spec ) { ?>
          <span class="icon icon_leader" title="Хит продаж"></span>
        <?php } ?>
        <?php if( $model->novelty ) { ?>
          <span class="icon icon_new" title="Новинка"></span>
        <?php } ?>
        <?php if( $model->free_delivery ) { ?>
          <span class="icon icon_free-delivery" title="Бесплатная доставка"></span>
        <?php } ?>
        <?php if( $model->quick_delivery ) { ?>
          <span class="icon icon_fast-delivery" title="Быстрая доставка"></span>
        <?php } ?>
        <?php if( $model->discount ) { ?>
          <span class="icon icon_best-price" title="Лучшая цена"></span>
        <?php } ?>
        */ ?>
        <div class="product-card--sharing">
          Поделиться
          <div class="ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter" data-bare></div>
        </div>
      </div>

      <div class="product-card--info-column">
        <div class="product-card--primary-info-group">
          <div class="product-card--row">
            <div class="product-card--group product-card--group_avail-group">
              <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
                <div class="product-card--avail">Нет в наличии</div>
              <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
                <div class="product-card--avail">Под заказ</div>
              <?php } else { ?>
                <div class="product-card--avail">В наличии на складе</div>
              <?php }?>

              <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
                <div class="product-card--old-price">
                  <?php echo PriceHelper::price($model->getPriceOld(), ' <span class="currency"><span>₽</span></span>')?>
                </div>
              <?php } ?>
              <div class="product-card--price">
                <?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>')?>
                <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
                  <div class="product-card--discount">
                    28%
                  </div>
                <?php } ?>
              </div>
            </div>

            <div class="product-card--group product-card--group_params-group">
              <div class="product-card--terms">Срок поставки: 3-4 дня</div>

              <table class="product-card--short-params">
                <tr>
                  <td>Длина рулона (м):</td>
                  <td>10</td>
                </tr>
                <tr>
                  <td>Ширина рулона (м):</td>
                  <td>0,53</td>
                </tr>
                <tr>
                  <td>Подгон в рулоне (м):</td>
                  <td>0,5</td>
                </tr>
              </table>
            </div>
          </div>

          <div class="product-card--row product-card--row_buy-block">
            <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
              <div class="product-card--buttons-group">
                <?php echo $this->basket->ui->buttonAdd($model, array('Купить', 'В корзину'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')), \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
                <div class="text-center">
                  <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Купить в 1 клик', ['class' => 'product-card--fast-order-link'], [
                      'name' => $model->getName(),
                      'url' => $model->getUrl(),
                      'img' => $model->image->pre
                  ])?>
                </div>
              </div>
            <?php } else {?>
              <?php //OboimaHelper::requestOrderButton($model)?>
            <?php }?>

            <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
              <div class="product-card--spinner spinner js-spinner">
                <button class="spinner-down js-spinner-down">–</button>
                <?php echo $this->basket->ui->inputAmountButtonAdd('.product-card--buy-btn', ['class' => 'inp', 'id' => 'number_of_rolls']);?>
                <button class="spinner-up js-spinner-up">+</button>
                <div class="spinner-unit">рулонов</div>
              </div>
            <?php }?>

            <div class="product-card--buttons-group">
              <a class="product-card--calculator-link js-overlay" href="#calculator-popup">Рассчитать количество</a>
            </div>
          </div>

          <div class="product-card--found-cheaper">
            Нашли дешевле? Снизим цену!
            <a class="js-overlay" href="#found-cheaper-popup">Получить скидку</a>
          </div>

          <div class="product-card--row product-card--row_delivery-and-payment">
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
        </div>

        <div class="product-card--collection-group">
          <div class="product-card--producer">
            <div class="product-card--producer-caption">Фабрика</div>
            <div class="product-card--producer-logo">
              <a href=""><img src="/f/images/producer-1.png" alt="" /></a>
            </div>
          </div>
          <div class="product-card--collection">
            <div class="product-card--collection-caption">Коллекция</div>
            <div class="product-card--collection-image">
              <a href=""><img src="/f/product/pre_rectangle.jpg" alt="" /></a>
            </div>
            <div class="product-card--collection-name">
              <a href="">ANTIVANDAL</a>
            </div>
            <div class="product-card--collection-amount">27 артикулов</div>
          </div>
        </div>

        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard()))?>
      </div>
    </div>
  </div>
</div>

<?php /*
<div class="product-card--additional">
  <?php  if( $relatedDataProvider->totalItemCount > 0 ) { ?>
  <div class="spoiler spoiler_mobile js-mobile-spoiler is-collapsed-on-mobile">
    <div class="wrapper only-mobile">
      <div class="spoiler--header js-mobile-spoiler-anchor">
        Сопутствующие товары
        <i class="icon"></i>
      </div>
    </div>
    <div class="spoiler--body js-mobile-spoiler-body">
      <section class="additional-vitrine js-vitrine-wrapper">
        <header class="additional-vitrine--header">
          <div class="additional-vitrine--header-content">
            <?php echo $this->textBlockRegister('Текст сопутствующие товары в карточке', '<div class="additional-vitrine--caption">сопутствующие товары</div>
            <div class="additional-vitrine--description">
              <p>Рекомендуем также обратить внимание на эти товары</p>
              <p>Они вам пригодятся.</p>
            </div>', null);?>
            <div class="additional-vitrine--controls">
              <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
              <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
            </div>
          </div>
        </header>
        <?php $this->widget('FListView', array(
            'htmlOptions' => array('class' => 'vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider'),
            'dataProvider' => $relatedDataProvider,
            'itemsTagName' => null,
            'itemView' => '/product/_product_block',
          )); ?>
      </section>
    </div>
  </div>
  <?php } ?>
</div>
*/ ?>

<?php /* if( $similarDataProvider->totalItemCount > 0 ) { ?>
<div class="spoiler spoiler_mobile js-mobile-spoiler is-collapsed-on-mobile">
  <div class="wrapper only-mobile">
    <div class="spoiler--header js-mobile-spoiler-anchor">
      Аналоги
      <i class="icon"></i>
    </div>
  </div>
  <div class="spoiler--body js-mobile-spoiler-body">
    <section class="additional-vitrine js-vitrine-wrapper">
      <?php $this->widget('FListView', array(
          'htmlOptions' => array('class' => 'vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider'),
          'itemsTagName' => null,
          'dataProvider' => $similarDataProvider,
          'itemView' => '/product/_product_block',
        )); ?>
      <header class="additional-vitrine--header additional-vitrine--header_with-bg">
        <div class="additional-vitrine--header-content">
          <?php echo $this->textBlockRegister('Текст аналоги в карточке', '<div class="additional-vitrine--caption">аналоги</div>
          <div class="additional-vitrine--description">
            <p>Рекомендуем также обратить внимание на эти товары</p>
            <p>Они вам пригодятся.</p>
          </div>', null);?>
          <div class="additional-vitrine--controls">
            <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
            <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
          </div>
        </div>
      </header>
    </section>
  </div>
</div>
<?php  } */ ?>

<section class="other-section mobile-spoiler js-mobile-spoiler is-collapsed">
  <div class="other-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
    <span>Похожие обои по рисунку</span>
  </div>
  <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
    <div class="other-section--tags">
      <a href="">Винтаж</a>,
      <a href="">Восточный рисунок</a>,
      <a href="">Вензель</a>,
      <a href="">Дамаск</a>
    </div>
    <div class="vitrine-slider-container">
      <div class="vitrine-slider js-vitrine-slider">
        <?php for ($i = 1; $i <= 7; $i++) { ?>
          <a class="product" href="">
            <div class="product--image">
              <img src="/f/product/pre_882cb62a4470de9dacd596e3ec833792.jpg" alt="" />
            </div>
            <div class="product--name">
              Арт. OP22208
            </div>
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
</section>

<section class="other-section mobile-spoiler js-mobile-spoiler is-collapsed">
  <div class="other-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
    <span>Вы смотрели</span>
  </div>
  <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
    <div class="vitrine-slider-container">
      <div class="vitrine-slider js-vitrine-slider">
        <?php for ($i = 1; $i <= 7; $i++) { ?>
          <a class="product" href="">
            <div class="product--image">
              <img src="/f/product/pre_882cb62a4470de9dacd596e3ec833792.jpg" alt="" />
            </div>
            <div class="product--date-seen">30.03.2018</div>
            <div class="product--name">
              Арт. OP22208
            </div>
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
</section>

<section class="questions-section">
  <div class="wrapper">
    <div class="questions-section--content">
      <div class="group">
        <div class="questions-section--caption">Остались вопросы?</div>
        <div class="questions-section--text">
          <p>Мы всё знаем про обои, звоните прямо сейчас:</p>
          <p class="questions-section--phone">8-800-555-64-34</p>
          <p class="questions-section--phone">8(495)-737-64-34</p>
          <p>С удовольствием ответим на ваши вопросы</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="responses-section mobile-spoiler js-mobile-spoiler is-collapsed">
  <div class="responses-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
    <span>Отзывы</span>
  </div>
  <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
    <?php $this->renderPartial('one/_cackle', ['model' => $model])?>
  </div>
</section>

<div class="popup calculator-popup"
     id="calculator-popup"
     data-roll-width="0.53"
     data-roll-height="10.05">
  <button class="popup--close js-close-popup"></button>
  <div class="popup--caption"><span>Расчет количества рулонов</span></div>

  <div class="calculator-popup--sizes">
    <dl class="item item_length">
      <dt>Длина рулона:</dt>
      <dd v-text="ROLL_H + ' м'"></dd>
    </dl>
    <dl class="item item_width">
      <dt>Ширина рулона:</dt>
      <dd v-text="ROLL_W + ' м'"></dd>
    </dl>
  </div>

  <div class="calculator-popup--tabs">
    <div class="calculator-popup--tabs-menu">
      <ul>
        <li v-class="is-active: isRoomCalc">
          <a v-on="click: setTypeOfCalc('room')">
            На комнату
          </a>
        </li>
        <li v-class="is-active: isWallCalc">
          <a v-on="click: setTypeOfCalc('wall')">
            На 1 стену
          </a>
        </li>
      </ul>
    </div>
    <div class="calculator-popup--tab">
      <div class="calc-form">
        <div class="form-row"
             v-if="isRoomCalc">
          <div class="form-field">
            <input type="text" id="calc-1" class="inp"
                   v-model="lengthOfRoom" placeholder="Длина помещения, м">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="calc-2" class="inp" v-if="isRoomCalc"
                   v-model="widthOfRoom" placeholder="Ширина помещения, м">
            <input type="text" id="calc-2" class="inp" v-if="isWallCalc"
                   v-model="widthOfRoom" placeholder="Ширина стены, м">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="calc-3" class="inp"
                   v-model="heightOfRoom" placeholder="Высота потолка, м">
          </div>
        </div>
        <div class="calculator-popup--result-caption">
          Рекомендуемое количество рулонов
        </div>
        <div class="text-center">
          <input type="text" id="calc-result" class="inp calculator-popup--result" v-model="numberOfRolls" readonly>
        </div>
        <div class="text-center">
          <button type="button" class="calculator-popup--submit-btn"
                  v-on="click: calcPrice">
            Посчитать цену
          </button>
        </div>
        <div class="text-center">
          <p class="s12 m10">
            Результаты расчета носят рекомендательный характер. <br>
            Для более точного расчета звоните
          </p>
          <p class="s20">
            8 800 333-93-38
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  (function() { 'use strict';
    document.addEventListener('DOMContentLoaded', function() {
      var CALC = document.getElementById('calculator-popup');
      var CALC_ATTR_WIDTH = CALC.getAttribute('data-roll-width');
      var CALC_ATTR_HEIGHT = CALC.getAttribute('data-roll-height');

      new Vue({
        el: '#calculator-popup',

        data: {
          ROLL_W: parseFloat(CALC_ATTR_WIDTH.replace(',', '.')),
          ROLL_H: parseFloat(CALC_ATTR_HEIGHT.replace(',', '.')),
          typeOfCalc: 'room',
          lengthOfRoom: '',
          widthOfRoom: '',
          heightOfRoom: ''
        },

        computed: {
          isRoomCalc: function() {
            return this.typeOfCalc === 'room';
          },

          isWallCalc: function() {
            return this.typeOfCalc === 'wall';
          },

          numberOfRolls: function() {
            var l = parseFloat(this.lengthOfRoom.replace(',', '.')) || 1;
            var w = parseFloat(this.widthOfRoom.replace(',', '.')) || 1;
            var h = parseFloat(this.heightOfRoom.replace(',', '.')) || 1;

            var s1 = ((l + w)*2)*h;
            var s2 = w * h;
            var s3 = this.ROLL_W * this.ROLL_H;

            if (this.isRoomCalc) {
              return Math.ceil(s1 / s3);
            }

            else if (this.isWallCalc) {
              return Math.ceil(s2 / s3, 10);
            }
          }
        },

        methods: {
          setTypeOfCalc: function(type) {
            return this.typeOfCalc = type;
          },

          calcPrice: function() {
            $('#number_of_rolls').val(this.numberOfRolls).change();
            $.overlayLoader(false, $('#callback-popup'));
          }
        }
      });
    });
  }());
</script>
