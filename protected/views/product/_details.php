<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<div class="product--name">
  <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
</div>
<div class="product--article">
  <?php if( $article = $data->articul ) { ?>
    <?php echo "арт. ".$article; ?>
  <?php } ?>
</div>

<div class="group">
  <div class="product-details--left">
    <?php if( $features = $data->getFeatures() ) { ?>
    <div class="product-details--features">
      <?php foreach($features as $feature) { ?>
      <span class="feature">
        <img src="<?php echo $feature->image?>" alt="<?php echo $feature->name?>" />
      </span>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="product-details--description-block">
      <a href="<?php echo $data->getUrl()?>" class="vertical-group product--image">
        <?php if( $image = $data->getImage() ) { ?>
          <img class="animate-image" src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
        <?php } ?>
      </a>

      <?php if( ($parameter = $data->getParameterByKey('product_features')) && ($values = $parameter->getValues()) ) { ?>
      <div class="vertical-group product-details--description">
        <?php foreach(array_slice($values, 0, 5) as $variant) { ?>
        <p><?php echo $variant->name?></p>
        <?php } ?>
      </div>
      <?php } ?>

      <div class="vertical-group product-details--delivery">
        <p>Бесплатная доставка в пределах<br />МКАД: <a href="">завтра</a></p>
        <p><a href="">За МКАД или в регионы</a></p>
      </div>
    </div>
  </div>

  <div class="product-details--right">
    <?php if( $offers = $data->getOffers() ) { ?>
    <div class="vertical-group">
      <div class="s13 bb m3">Размеры в наличии:</div>
      <div class="product-details--sizes">
        <?php $this->renderPartial('_offers_table', array('offers' => $offers))?>
      </div>
    </div>
    <?php } ?>

    <div class="vertical-group">
      <div class="product-details--price-block">
        <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
          <div class="discount-half">
            <div class="discount-percent"><?php echo $economy?>%</div>
            <div class="economy-block">
              <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
                <div class="old-price">
                  <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
                </div>
              <?php } ?>
              <div class="economy">экономия <?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), 'руб.')?></div>
            </div>
          </div>
        <?php } ?>
        <div class="price-half">
          <div class="price">
            <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
          </div>
          <?php /* ?>
          <div class="product--gift-link">
            <a href="">+ подарок на 2 000 руб.</a>
          </div>
          <?php */ ?>
        </div>
      </div>
    </div>

    <div class="vertical-group">
      <div class="product-details--buttons">
        <?php echo ViewHelper::getFastOrderButton($data)?>
        <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn s19 uppercase buy-btn fr', 'href' => $this->createUrl('order/firstStep')))?>
      </div>
      <?php if( $data->isCreditAvailable() ) { ?>
      <div class="product-details--buttons">
        <a href="#" class="btn credit-btn css-tooltip" data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк."><span class="inner">Кредит</span><span class="min-price">от <?php echo PriceHelper::price($data->getCreditPrice(), ' руб.', '')?></span></a>
        <?php /*<a href="#" class="btn instalments-btn"><span class="inner">Рассрочка</span><span class="min-price">от 10 000 руб.</span></a>*/?>
      </div>
      <?php } ?>
    </div>

    <div class="vertical-group">
      <a href="<?php echo $data->getUrl()?>" class="s18">Перейти в карточку товара</a>
    </div>
  </div>
</div>