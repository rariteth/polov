<?php
/**
 * @var BasketController $this
 * @var array $_data_
 * @var \argilla\modules\score\components\ScoreApi $scoreApi
 */
?>

<div class="wrapper wide">
  <?php $this->renderOverride('_breadcrumbs');?>

  <div class="basket--group">
    <section class="basket--content">
      <div class="basket--header">
        <h1 class="h1 light"><?php echo Yii::app()->meta->setHeader('Ваша корзина')?></h1>

        <ul class="basket--steps">
          <li class="active">
            <span>Шаг 1: Выбор товара</span>
          </li>
          <li>
            <a href="<?php echo $this->createUrl('order/secondStep')?>">
              Шаг 2: Оформление заявки
            </a>
          </li>
          <li>
            <span>Заявка оформлена</span>
          </li>
        </ul>

        <a href="<?php echo $this->createUrl('order/secondStep')?>" class="only-mobile">Перейти на следующий шаг</a>
      </div>

      <?php
        $this->widget('FListView', array(
          'tagName' => null,
          'itemView' => 'products/_product_block',
          'template' => $this->renderPartial('products/_products', $_data_, true),
          'dataProvider'=> new FArrayDataProvider($this->basket->collection, array('pagination' => false)),
        ));
      ?>


      <div class="basket--footer">
        <?php /*
        <div class="basket--discount-card">
          <form class="discount-form" action="/" method="post">
            <label for="basket-discount-card" class="basket-discount-card--label">
              Номер дисконтной карты
            </label>
            <div class="form-field">
              <input type="text" class="inp" id="basket-discount-card" />
              <div class="form-success-message">
                Карта успешно активирована
              </div>
            </div>
            <div class="form-submit">
              <button class="basket-discount-card--submit">Применить</button>
            </div>
          </form>
        </div>
      */?>
        <?php if( !Yii::app()->user->isGuest && $scoreApi->getBalance() > 0 ) {?>
          <div class="basket--bonuses">
            <form class="discount-form" action="/" method="post">
              <label for="basket-discount-bonuses" class="basket-discount-bonuses--label">
                Использовать бонусные баллы
              </label>
              <div class="form-field">
                <input type="text" class="inp bonuses-inp" id="basket-discount-bonuses" />
              </div>
              <a href="#" class="form-reset"></a>
              <div class="form-hint">
                У вас есть <?php echo PriceHelper::number($scoreApi->getBalance());?> баллов. <a href="#">Можно использовать</a> <?php echo PriceHelper::number($scoreApi->getBalanceAllowedForBasket($this->basket));?> баллов
              </div>
            </form>
          </div>
        <?php }?>
      </div>

    </section>

    <div class="basket-aside-wrapper js-basket-aside">
      <aside class="basket--aside">
        <div class="basket-aside--caption">Ваша заявка</div>

        <div class="basket-aside--inner">
          <?php /*
          <div class="bonuses-block">
            <?php if ( false ) { ?>
              <div class="text-center">
                <div class="bb">У вас пока нет бонусных баллов</div>
                <div class="m15">Баллами можно оплачивать покупку</div>
                1 балл = 1 рубль <a href="#" class="product-card--hint js-ajax-overlay"></a>
              </div>
            <?php } else if ( true ) { ?>
              <div class="bonuses-block--top">
                <div class="bonuses-block--value">7383</div>
                <div class="group">
                  <div class="medium">Всего бонусных баллов</div>
                  вы можете использовать 5837
                </div>
              </div>
              <div class="bonuses-block--bottom">
                <input type="text" class="inp" placeholder="1 балл = 1 рубль" />
                <span class="btn">Потратить</span>
              </div>
            <?php } ?>
          </div>
          */ ?>

          <?php if( $sumWithoutDiscount = WineHelper::getBasketSumWithoutDiscount() ) {?>
            <table class="basket-aside--table">
              <tr>
                <th>Стоимость без скидки</th>
                <td><?php echo PriceHelper::price($sumWithoutDiscount, ' руб.');?></td>
              </tr>

                <?php /*
                <tr>
                  <th>Скидка по дисконтной карте</th>
                  <td>12 855 руб.</td>
                </tr>
                <tr>
                  <th>Использование баллов</th>
                  <td>980 руб.</td>
                </tr>
                <tr>
                  <th>Будет использовано баллов</th>
                  <td>+800 баллов</td>
                </tr>
                */?>

              <tr class="basket-aside--sum">
                <th>
                  Итого:
                </th>
                <td>
                  <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency">руб.</span>')?>
                </td>
              </tr>

              <?php /*
              <tr class="basket-aside--table-bonuses">
                <th>Будет начислено баллов</th>
                <td>+ 983 балла</td>
              </tr>
              */ ?>
            </table>
          <?php }?>

          <div class="basket-aside--btn">
            <a href="<?php echo $this->createUrl('order/secondStep')?>">Следующий шаг</a>
          </div>
        </div>
      </aside>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          $(function() {
            if ( WINDOW_WIDTH > PORTRAIT_TABLET_WIDTH || WINDOW_WIDTH <= SMALL_MOBILE_WIDTH ) return;
            $('.basket--aside').css('margin-top', -$('.basket--footer').height());
          });
        });
      </script>
    </div>
  </div>
</div>