<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>

<?php
$inPack = floatval($model->value_in_pack);
$unitInPack = ViewHelper::unit($model->unit_in_pack); //единица измерения
$unit = ViewHelper::unit($model->unit); //единица продажи

$showInPack = $inPack != 1 && !empty($inPack);
$mainUnit = $unitInPack ? $unitInPack : $unit; // подставляется единаца в зависимосте от условия
$otherUnit = $unitInPack;
$calc = $unitInPack && $showInPack;
$reserve = $model->unit_in_pack == 1 && $model->unit == 4;// 1 - м2; 4 - уп
$amountLabel = $calc ? 'Нужно использовать' : 'Количество';
$calcLabel = $model->unit_in_pack == 1 ? 'Для Вашего метража' : 'Сколько вам нужно';
if( $unitInPack != $unit )
{
  $amountSuffix = $unit;
  //if($showInPack)
    $amountSuffix .= ' (<span v-html="needUse">'.$inPack.'</span>) '.$unitInPack;
}
else
{
  $amountSuffix = $unit;
}

$minOrderCount = !empty(($minOrderCount = $model->getMinimalOrder())) ? $minOrderCount : 1;

$dataCalculator = ['unitInPack'=>$unitInPack, 'inPack'=>$inPack, 'minOrderCount'=>$minOrderCount, 'mainUnit'=>$mainUnit, 'calc'=>$calc, 'calcLabel'=>$calcLabel, 'amountLabel'=>$amountLabel, 'amountSuffix'=>$amountSuffix, 'unit'=>$unit, 'reserve'=>$reserve];

?>

<div id="js-card-price-app-<?php echo $model->id?>" class="product-card__controls-column js-card-price-app" data-default-offer='<?=$model->getBasketObjectJson()?>' data-target-button=".js-cart-basket-button" data-target-fast-button=".js-cart-fast-button">

  <?php if( $offers = $model->getSortedOffersWithParameter(false) ) {?>
    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $label = implode(' / ', array_map(function (ParameterDto $parameter) {
                return $parameter->name;
              },
              $defaultOffer->getParameters())
            )?>
      <div class="product-card__variants">
        <div class="product-card__variants-label"><?php echo $label?>:</div>
        <div class="product-card__sizes">

          <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
            <ul class="product-card__variants-list">
              <li class="item js-radio"
                  v-bind:class="getClass(offer)"
                  v-bind:data-size="offer.text"
                  v-for="(offer, index) in offersList"
                  v-show="index < 3 || expanded"
                  @click="click(offer)">
                <label v-bind:class="'radio js-radio ' + (isActive(offer.id) ? 'is-checked' : '')">
                  <input type="radio" name="product-color">{{offer.text}}
                </label>
              </li>
              <li class="item-more" v-if="offersList.length > 3">
                <button @click="expanded = !expanded" v-text="expanded ? 'свернуть' : 'показать ещё'"></button>
              </li>
            </ul>
          </offers-list-component>
        </div>
      </div>
    <?php }?>

  <?php } ?>

  <?php /*if( $offers = $model->getOffersWithParameter(false) ) {?>
    <?php $grouped = $model->getOffersGroupedByPrams()?>
    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $parameters = $defaultOffer->getParameters()?>
          <?php foreach($parameters as $parameter) {?>
              <div class="product-card__variants">
                <div class="product-card__variants-label"><?php echo $parameter->name?>:</div>
                <div class="product-card__sizes">
                    <ul class="product-card__variants-list">
                      <?php foreach($grouped[$parameter->name] as $variantName => $offers) {?>
                        <li class="item js-radio">
                          <label class="radio js-radio">
                            <input type="radio" name="product-parameter-<?php echo $parameter->parameterNameId;?>" data-offers="<?php echo json_encode(array_keys($offers));?>"><?php echo $variantName;?>
                          </label>
                        </li>
                      <?php }?>
                    </ul>
                </div>
              </div>
        <?php }?>
    <?php }?>

  <?php }*/?>

  <?php $this->renderPartial('one/_calculator', Arr::mergeAssoc($_data_, $dataCalculator) );?>

  <?php $this->renderPartial('one/_buy_with_popup', $_data_);?>

  <div class="product-card__order-disclaimer" style="margin-bottom: 1em" >
    <div class="product-card__order-disclaimer-text m10">
      После заказа товара менеджер магазина проверит наличие товара у&nbsp;поставщика.
    </div>
  </div>

  <div class="product-card__order-disclaimer">
    <?php $deliveryText = $this->textBlockRegister('card-delivery-small'.str_replace('/', '_', $this->curcity['url']), null, [], ['{region}' => '<span class="dadata-city-name">Другие регионы <b>Росии</b></span>'])?>
    <div class="product-card__order-soc">
      <div>Напишите нам в мессенджеры:</div>
      <div>
        <a href="<?php echo $this->getCopyright('wa');?>" target="_blank"><img src="/i/whatsapp.svg" alt="whatsapp" title="whatsapp"></a>
        <a href="<?php echo $this->getCopyright('tg');?>" target="_blank"><img src="/i/Telegram.svg" alt="telegram" title="telegram"></a>
      </div>
    </div>
    <div class="product-card__order-info">
      <div>
        <div class="product-card__order-info_icon"><a class="js-overlay" href="#installment-popup" data-event="click" data-event-name="callopen"><img src="/i/calendar.png" /></a></div>
        <div class="product-card__order-info_text"><a class="js-overlay" href="#installment-popup" data-event="click" data-event-name="callopen">Рассрочка без %</a></div>
      </div>
      <div>
        <div class="product-card__order-info_icon"><a class="js-overlay" href="#montaj-popup" data-event="click" data-event-name="callopen"><img src="/i/support.png" /></a></div>
        <div class="product-card__order-info_text"><a class="js-overlay" href="#montaj-popup" data-event="click" data-event-name="callopen">Монтаж под ключ</a></div>
      </div>
      <div>
        <div class="product-card__order-info_icon"><a class="js-overlay" href="#samples-popup" data-event="click" data-event-name="callopen"><img src="/i/home.png" /></a></div>
        <div class="product-card__order-info_text"><a class="js-overlay" href="#samples-popup" data-event="click" data-event-name="callopen">Образцы на дом</a></div>
      </div>
      <div>
        <div class="product-card__order-info_icon"><img src="/i/cargo-truck.png" /></div>
        <div class="product-card__order-info_text"><?php echo $deliveryText;?></div>
      </div>
    </div>
  </div>
  
</div>


<script language="JavaScript">
  // Код вынесен из блока js-card-price-app во избежание конфликтав vue.js
  document.addEventListener('DOMContentLoaded', function() {
    $('body').on('click','.js-related-list-to-basket', function(e) {
      e.preventDefault();
      var relatedDataList = [];
      $('.js-basket-list .product').each(function(index, element) {
        var $this = $(element);
        var amount = $this.find('.amount-basket').val();
        var data = $this.find('.to-basket').data();
        relatedDataList[index] = {
          'id' : data.id,
          'type' : data.type,
          'amount' : amount
        }
      });

      $.post('basket/add_list', {'data' : relatedDataList}, function(response) {
        $('.js-close-popup-related-list').trigger('click');
      });
    });
  });
</script>