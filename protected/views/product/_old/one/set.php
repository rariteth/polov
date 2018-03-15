<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var Showcase $similarTabs
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var Product $model
 * @var CDataProvider $compositionDataProvider
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs_product');?>
</div>

<script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>

<div class="product-card set-card js-ecommerce-detail" data-ecommerce="<?php echo $this->eeCommerce->json('detail', [$model]) ?>">
  <div class="wrapper wide">
    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 light m10 only-mobile'))?>
    <div class="product-card--main">
      <div class="product-card--second-column js-gallery">
        <?php if( $image = $model->getImage() ) { ?>
          <a href="<?php echo $image?>" class="js-gallery-item">
            <img src="<?php echo $image->big?>" alt="<?php echo CHtml::encode($model->getHeader())?>" class="js-animate-image" />
          </a>
        <?php } ?>
        <?php $this->renderPartial('one/_gallery', $_data_);?>

        <div class="product-card--params">
          <dl class="param socials-row not-mobile">
            <dt class="product--param-name">Поделиться:</dt>
            <dd class="product--param-value">
              <div class="share-block">
                <div class="ya-share2"
                     data-bare="true"
                     data-services="vkontakte,facebook,odnoklassniki,twitter,gplus,viber,whatsapp,telegram"
                     data-title="<?php echo CHtml::encode(Utils::stripText($model->getHeader(), 50))?>"
                     data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
                     data-description="<?php echo CHtml::encode(Utils::stripText(strip_tags($model->notice), 120))?>"
                     data-event="click"
                     data-event-name="product.share">
                </div>
              </div>
            </dd>
          </dl>
        </div>
      </div>

      <div class="product-card--third-column">
        <div class="product--actions">
          <?php if( $model->recommendable ) { ?>
            <span class="icon leader">Лидер продаж</span>
          <?php } ?>
          <?php if( $model->novelty ) { ?>
            <span class="icon new">Новинка</span>
          <?php } ?>
          <?php if ( $model->discount ) { ?>
            <span class="icon sale">Акция</span>
          <?php } ?>
        </div>

        <div class="product-card--article">Назовите код товара <?php echo $model->getCode()?></div>
        <!--noindex-->
        <?php ViewHelper::header($model->getHeader(), 'div', array('class' => 'h1 light m10 not-mobile'))?>
        <!--/noindex-->

        <div class="product-card--buy-block">
          <div class="product-card--price-block">
            <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
              <div class="product-card--price">
                <div class="group">
                  <div class="product-price--label">
                    Стоимость вин<span class="not-mobile">, входящих в сет</span>
                  </div>
                  <div class="group">
                    <div class="old-price" data-price="<?php echo $model->getPriceOld()?>">
                      <?php echo PriceHelper::price($model->getPriceOld(), null)?>
                      <div class="product-price--currency">
                        руб.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
            <div class="product-card--price">
              <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
                <div class="group">
                  <div class="product-price--label not-mobile">
                    Скидка
                  </div>
                  <div class="product-card--economy" data-economy="<?php echo $economy;?>">-<?php echo $economy?>%</div>
                </div>
              <?php } ?>
              <div class="group">
                <div class="product-price--label">
                  Цена сета
                </div>
                <div class="group">
                  <div class="price" data-price="<?php echo $model->getPrice() ?>" data-discount-data="<?php echo CHtml::encode($model->set_discount_matrix);?>"><?php echo PriceHelper::price($model->getPrice(), null)?></div>
                  <div class="product-price--currency">
                    руб.
                  </div>
                </div>
              </div>
            </div>

            <?php if( $score = $model->getScore() ) {?>
              <div class="product-card--bonuses">
                <span class="product-card--score" data-score="<?php echo $score;?>"><?php echo WineHelper::score($score);?></span> <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product-card--hint js-ajax-overlay"></a>
              </div>
            <?php }?>

          </div>
          <div class="product-card--amount-block">
            <div class="spinner js-spinner">
              <span class="spinner--down js-spinner-down"></span>
              <?php echo $this->basket->ui->inputAmountButtonAdd('.product-card--buy-btn', ['class' => 'inp']);?>
              <span class="spinner--up js-spinner-up"></span>
              <span class="spinner--units">шт.</span>
            </div>
          </div>
          <div class="product-card--buttons">
            <?php echo $this->favorite->ui->buttonAdd($model, '', array('class' => 'product-card--fav-btn'), argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>

            <?php if( Yii::app()->user->isCallcenterOperator() ) {?>
              <?php if( $model->dump == ProductDump::AVAILABLE ) { ?>
                <div class="product--availability is-avail">В наличии</div>
              <?php } else if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
                <!--noindex--><div class="product--availability avail-not">Нет в наличии</div><!--/noindex-->
              <?php } else if( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
                <div class="product--availability avail-order">Под заказ</div>
              <?php } ?>
            <?php }?>

            <?php if( true /*$model->dump != ProductDump::NOT_AVAILABLE*/ ) {?>
              <?php echo $this->basket->ui->buttonAdd($model, ['Хочу купить', 'Хочу купить'], [
                'class' => 'product-card--buy-btn js-ecommerce-add',
                'data-ecommerce' => json_encode($this->eeCommerce->add($model, $model->section->name)),
              ], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
              <?php WineHelper::fastOrderButton($model)?>
            <?php } else {?>
              <?php WineHelper::requestOrderButton($model)?>
            <?php }?>
          </div>
        </div>

        <?php echo $this->textBlock('features_card');?>

        <?php /*
        <div class="product-card--availability">
          <a href="#" class="product-card--shop is-avail">
            м. Ленинский пр-т &mdash; в наличии
          </a>

          <a href="#" class="product-card--shop not-avail">
            м. Савеловская &mdash; под заказ
          </a>
        </div>
        */ ?>

        <div class="share-block only-mobile">
          <div class="share-block--caption">
            Поделиться
          </div>
          <div class="ya-share2"
               data-bare="true"
               data-services="vkontakte,facebook,odnoklassniki,twitter,gplus,viber,whatsapp,telegram"
               data-title="<?php echo CHtml::encode(Utils::stripText($model->getHeader(), 50))?>"
               data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
               data-description="<?php echo CHtml::encode(Utils::stripText(strip_tags($model->notice), 120))?>"
               data-event="click"
               data-event-name="product.share">
          </div>
        </div>

        <?php $this->renderPartial('one/_volume_list', $_data_);?>

        <?php $this->renderPartial('one/_years_list', $_data_);?>


        <?php if ( !empty($model->notice) ) { ?>
          <?php if(!$model->index_notice) echo '<!--noindex-->'; ?>
          <div class="product-card--description js-mobile-spoiler is-expanded">
            <div class="inner">
              <div class="h1 thin m10 js-mobile-spoiler-anchor">Описание</div>

              <div class="text-container js-mobile-spoiler-body">
                <?php echo $model->notice?>
              </div>
            </div>
            <span class="description--toggler js-toggle-description"><span class="collapsed-text">Читать далее</span><span class="expanded-text">Свернуть</span></span>
          </div>
          <?php if(!$model->index_notice) echo '<!--/noindex-->'; ?>
        <?php } ?>

      </div>
    </div>

    <?php if($compositionDataProvider->totalItemCount > 0) { ?>
    <div class="h1 light text-center m10 set-list-caption">
      В сет входят:
    </div>
    <?php } ?>
  </div>

  <?php if($compositionDataProvider->totalItemCount > 0) { ?>
  <div class="vitrine-tabs set-list-vitrine">
    <div class="tabs-content">
      <div class="wrapper wide">
        <?php
        $this->widget('FListView', [
          'listName' => 'Состав сета / ' . $model->name,
          'id' => 'sets_composition',
          'itemsCssClass' => 'vitrine tile-view',
          'dataProvider' => $model->getCompositionDataProvider(),
          'itemView' => '_product_block_set_part',
        ]);
        ?>
      </div>
    </div>
  </div>
  <?php } ?>

  <div class="wrapper wide">
    <div class="responses-double-section">
      <?php $this->renderPartial('one/_reviews', $_data_);?>
    </div>
  </div>

  <?php if( $content = $this->getAssignmentContent('card', [$model->section]) ) {?>
    <?php echo $content;?>
  <?php }?>


  <?php /*
  <div class="wrapper wide responses-double-section">
    <div class="advices-section">
      <div class="h2 bb uppercase m10 text-center">Винные советы</div>

      <div class="text-slider-wrapper">
        <div class="advices-slider js-text-slider">
          <div class="item">
            <div class="item--inner">
              Вина, особенно старые вина, требуют очень деликатного обращения.
              Они должны храниться при определенной температуре и влажности,
              в определенном положении. Желательно для этих целей выделить отдельные или хорошо изолированные помещения, но далеко не у всех есть оборудованный погреб.
            </div>
          </div>
          <div class="item">
            <div class="item--inner">
              Вина, особенно старые вина, требуют очень деликатного обращения.
            </div>
          </div>
        </div>
        <div class="text-slider-prev js-text-slider-prev"></div>
        <div class="text-slider-next js-text-slider-next"></div>
      </div>
    </div>

    <?php $this->renderPartial('one/_reviews', $_data_);?>
  </div>
  */ ?>

  <div class="wrapper wide producer-double-section">

    <?php //$this->renderPartial('one/_recommendable', $_data_);?>

    <?php if( $model->content ) {?>
      <div class="producer-section js-mobile-spoiler is-collapsed">
        <div class="h1 thin uppercase m25 text-center js-mobile-spoiler-anchor">О производителе</div>
        <div class="text-container js-mobile-spoiler-body">
          <?php echo $model->content;?>
        </div>
      </div>
    <?php }?>
  </div>

  <?php $this->renderPartial('one/_similar_tabs', $_data_);?>

</div>
<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function(){
      var targets = ['offerDetail1'];
      <?php if($model->dump != 0) { ?>
      targets.push('offerDetail2');
      <?php } ?>
      <?php if($model->dump == 1) { ?>
      targets.push('offerDetail3');
      <?php } ?>
      targets.map(function(target){
        window.tagManager.getYa().reachGoal(target);
      });
    }, 2000);
  });
</script>
