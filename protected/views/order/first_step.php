<?php
/**
 * @var BasketController $this
 * @var array $_data_
 * @var \argilla\modules\score\components\ScoreApi $scoreApi
 */
?>

<div class="wrapper wide">
  <?php $this->renderOverride('_breadcrumbs');?>

  <div class="basket--group js-ecommerce-checkout" data-ecommerce="<?php echo $this->eeCommerce->json('checkout', [$this->basket->collection, 1]) ?>">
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
        $this->widget('FListView', [
          'tagName' => null,
          'itemView' => 'products/_product_block',
          'template' => $this->renderPartial('products/_products', $_data_, true),
          'dataProvider'=> new FArrayDataProvider($this->basket->collection, array('pagination' => false)),
        ]);
      ?>

      <?php /*
      <div class="basket--footer">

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
      </div>     */?>

    </section>

    <div class="basket-aside-wrapper js-basket-aside">
      <aside class="basket--aside">
        <div class="basket-aside--caption">Ваша заявка</div>

        <div class="basket-aside--inner">

          <?php if( !Yii::app()->user->isGuest && !empty($scoreApi->getBalanceAllowedForBasket($this->basket)) ) {?>
            <div class="bonuses-block">
              <?php if ( empty($scoreApi->getBalance()) ) { ?>
                <div class="text-center">
                  <div class="bb">У вас пока нет бонусных баллов</div>
                  <div class="m15">Баллами можно оплачивать покупку</div>
                  1 балл = 1 рубль <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product-card--hint js-ajax-overlay"></a>
                </div>
              <?php } else { ?>
                <div class="bonuses-block--top">
                  <div class="bonuses-block--value"><?php echo PriceHelper::number($scoreApi->getBalance());?></div>
                  <?php $maxSpendScore = min($scoreApi->getBalance(), $scoreApi->getBalanceAllowedForBasket($this->basket));?>
                  <div class="group">
                    <div class="medium">Всего бонусных баллов</div>
                    вы можете использовать <?php echo PriceHelper::number($maxSpendScore);?>
                  </div>
                </div>
                <div class="bonuses-block--bottom">
                  <input id="js-bonuses-input" type="text" class="inp" placeholder="1 балл = 1 рубль" value="<?php echo $scoreApi->getSpendScore();?>"/>
                  <?php if( empty($scoreApi->getSpendScore()) ) {?>
                    <span class="btn" id="js-bonuses-apply" data-max-spend-score="<?php echo $maxSpendScore;?>">Потратить</span>
                  <?php } else {?>
                    <span class="btn" id="js-bonuses-cancel">Отмена</span>
                  <?php }?>
                </div>

                <script language="JavaScript">
                  document.addEventListener('DOMContentLoaded', function() {

                    function initBasketScripts() {
                      $('#js-bonuses-input').typeNumberOnly();

                      $('#js-bonuses-input').pressEnter(function(){
                        $('#js-bonuses-apply').trigger('click');
                      });

                      $('#js-bonuses-apply').on('click', function(e) {
                        e.preventDefault();

                        var score = $('#js-bonuses-input').val();

                        if( score === '' || score <= 0 ) {
                          dialog('alert', 'Введите баллы!', { labels: { ok: 'Ok'} });
                          return;
                        }

                        if( score > $(this).data('max-spend-score') ) {

                          if( $(this).data('max-spend-score') == 0 )
                            dialog('alert', 'Вы не можете потратить баллы на эту покупку', { labels: { ok: 'Ok'} });
                          else
                            dialog('alert', 'Нельзя потратить больще чем ' + $(this).data('max-spend-score') + ' баллов', { labels: { ok: 'Ok'} });

                          return;
                        }

                        $.fn.collection('<?php echo $this->basket->keyCollection?>').send({
                          action : 'applyScore',
                          data : {score : score}
                        });
                      });

                      $('#js-bonuses-cancel').on('click', function(e) {
                        e.preventDefault();
                        $.fn.collection('<?php echo $this->basket->keyCollection?>').send({
                          action : 'applyScore',
                          data : {score : 0}
                        });
                      });
                    };

                    initBasketScripts();

                    $(document).on('afterReplaceWith', function(){
                      initBasketScripts();
                    });
                  });
                </script>
              <?php } ?>
            </div>
          <?php }?>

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
 */?>
              <?php if( $scoreApi->getSpendScore() ) {?>
                <tr>
                  <th>Использование баллов</th>
                  <td><?php echo PriceHelper::number($scoreApi->getSpendScore());?> руб.</td>
                </tr>
              <?php }?>

              <tr class="basket-aside--sum">
                <th>
                  Итого:
                </th>
                <td>
                  <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency">руб.</span>')?>
                </td>
              </tr>

              <?php if( $economy = PriceHelper::getEconomy($sumWithoutDiscount,  $this->basket->getSumTotal()) ) {?>
                <tr>
                  <th>Вы экономите</th>
                  <td><?php echo PriceHelper::price($economy, ' руб.');?></td>
                </tr>
              <?php }?>

              <?php if( $score = WineHelper::calcBasketScore($this->basket) ) {?>
                <tr class="basket-aside--table-bonuses">
                  <th>Будет начислено баллов</th>
                  <td><?php echo WineHelper::score($score);?></td>
                </tr>
              <?php }?>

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