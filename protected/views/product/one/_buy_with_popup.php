<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var bool $showRelatedByExpose
 */
$this->basket->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'add') {
    var resp = $('<div>' + response + '</div>');
    var relatedBlock = resp.find('.has-related');
    if(relatedBlock.length)
    {
      var url = $('#js-related-block .js-ajax-overlay').data('base-url');
      $('#js-related-block .js-ajax-overlay').data('ajax-url', url);
      $('#js-related-block').show();
     }
  }
"));?>

  <div class="product-card__related-block" id="js-related-block" <?php echo $showRelatedByExpose ? '' : ' style="display: none"';?>>
    <div class="product-card__related-block-caption">Мы думаем вам понадобится</div>
    <div class="product-card__related-block-text">
      Мы&nbsp;подобрали ряд сопутствующих товаров которые рекомендуем приобрести.<br>
      Пожалуйста ознакомьтесь со&nbsp;списком товаров.
    </div>
    <a class="product-card__related-block-link js-ajax-overlay"
       href="#related-popup"
       data-ajax-url="<?php echo $this->createUrl('product/relatedProducts', ['id' => $model instanceof ProductOffer ? $model->product->id : $model->id]);?>"
       data-replase="related-popup-data"
       data-all-update="0"
       >Вам может понадобиться</a>
  </div>

  <div class="popup related-popup" id="related-popup" >
    <button class="popup__close js-close-popup js-close-popup-related-list"></button>
    <div id="related-popup-data"></div>
  </div>
