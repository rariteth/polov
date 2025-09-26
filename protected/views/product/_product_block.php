<?php
/**
 * @var ProductController $this
 * @var Product $data
 * @var int $index
 * @var FListView $widget
 */

$inPack = floatval($data->value_in_pack);
$unitInPack = ViewHelper::unit($data->unit_in_pack);
$unit = ViewHelper::unit($data->unit);
$mainUnit = $unitInPack ? $unitInPack : $unit;

?>

<div class="product">
  
  <?php if(empty($data->archive)){?>
      <?php if( !empty($widget->skin['isFavorite']) ) {?>
      <button class="product__remove-button">
        <?php echo $this->favorite->ui->buttonRemove($data, file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'))?>
      </button>
      <?php }?>
      <?php if( !empty($widget->skin['isCompare']) ) {?>
        <button class="product__remove-button">
          <?php echo $this->compare->ui->buttonRemove($data, file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'))?>
        </button>
      <?php }?>
  <?php }?>

  <?php if( $image = $data->getImage() ) { ?>
    <a class="product__image" href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>">
      <img class="js-lazy-pic" src="/i/sp.gif" data-src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader());?>">
    </a>
  <?php }?>
  
  <?php if(empty($data->archive)){?>
    <div class="product__icons action-icons">
      <?php $this->renderPartial('/product/components/icons', ['data' => $data, 'limit' => 4]);?>
    </div>
  <?php }?>
  
  <div class="product__name">
    <a href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
  </div>
  <?php if( $parameters = $data->getParametersTablet() ) {?>
    <div class="product__description">
      <?php $valueList = array_map(function (ProductParameterName $param){ return $param->value;}, $parameters)?>
      <?php echo implode(', ', $valueList);?>
    </div>
  <?php }?>
  
  <div class="product__footer">
    <?php if(empty($data->archive)){?>
      <div class="product__price">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
        <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), ' руб.')?></div>
        <?php }?>
        <div class="price"><?php echo PriceHelper::price($data->getPrice(), ' руб.')?></div>
      </div>
      <div class="product__unit">
        / <?php echo $data->unit_in_pack ? ViewHelper::unit($data->unit_in_pack) : ViewHelper::unit($data->unit);?>
      </div>
      <?php echo $this->basket->ui->buttonAdd(
        $data,
        ['В корзину', 'В корзину'],
        array(
          'class' => 'product__buy-button',
          'data-articul' => CHtml::encode($data->articul),
        ),
        \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
      );?>
    <?php }else{?>
      <div class="product-price-caption">В архиве</div>
      <a  class="product__buy-button"  href="<?php echo $this->curcity['url']?><?php  echo $data->getUrl() ?>">Подробнее</a>
    <?php }?>
  </div>
  
  <?php if(empty($data->archive)){?>
    <div class="product__basket_btn">
      <div class="product__item-price">
      <?php if( $unit != $mainUnit ) {?>
        <span>
           <?php echo PriceHelper::price($data->getPrice() * $inPack , ' руб.');?>/<?php echo $unit;?> - <?php echo $inPack?> <?php echo $mainUnit?>
        </span>
      <?php }?>
      </div>
    <?php echo $this->basket->ui->getFastOrderUI()->button($data, 'Заказать в 1 клик', [
          'class' => 'product-card__fast-order-link js-cart-fast-button',
        ],
        [
          'amountSuffix' => ($unitInPack != $unit ? $unit . ' (<span v-html="needUse">'.$inPack.'</span>) ' . $unitInPack : $unit),
          'amount' => (!empty(($minOrderCount = $data->getMinimalOrder())) ? $minOrderCount : 1),
          'sum' => PriceHelper::price($data->getPrice() * $inPack , ' руб.'),
          'name' => $data->getName(),
          'url' => $this->curcity['url'].$data->getUrl(),
          'img' => $data->image->pre,
          'price' => PriceHelper::price($data->getPrice(), ' руб.'),
          'articul' => $data->articul ? '<div class="fast-order-popup__product-article">Арт. '.$data->articul.'</div>' : ''
        ])?>
    </div>
    <div class="product__actions">
      <?php if( empty($widget->skin['isFavorite']) ) {?>
        <?php echo $this->favorite->ui->buttonAdd($data, '', array('class' => 'item item--favorite'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
      <?php }?>
      <?php if( empty($widget->skin['isCompare']) ) {?>
        <?php echo $this->compare->ui->buttonAdd($data, '', array('class' => 'item item--compare'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
      <?php }?>
      <?php if( $image = $data->getImage() ) { ?>
        <a class="item item--zoom js-ajax-overlay"
           href="#quick-view-popup"
           data-ajax-url="<?php echo $this->curcity['url']?><?php echo $data->getUrl() ?>"
           data-replase="quick-view-data"
           data-all-update="1"
           data-event="click"
           data-event-name="detailsClick"
           ></a>
      <?php }?>
    </div>
  <?php }?>
</div>

<?php
// Подключаем шаблона полсе последниго элемента
if(empty($data->archive) && !empty($widget->skin['showBanner'])
  && $widget->dataProvider->getItemCount() == $index + 1
  && $widget->dataProvider->getPagination()->getCurrentPage() == 0
)
  $this->renderPartial('_after_last_product_block')
?>