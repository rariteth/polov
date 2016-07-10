<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product line-view">
  <div class="product--inner">
    <div class="product--first-col">
      <div class="product--icons">
        <?php if( $data->novelty ) { ?>
          <span class="simple-icon new">new</span>
        <?php } ?>
        <?php if( $data->spec ) { ?>
          <span class="simple-icon leader">хит</span>
        <?php } ?>
        <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
          <span class="simple-icon sale">sale</span>
        <?php } ?>
      </div>

      <a href="<?php echo $data->getUrl()?>" class="product--image">
        <?php if( $image = $data->getImage() ) { ?>
          <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
        <?php } ?>
      </a>
    </div>

    <div class="product--second-col">
      <div class="product--name">
        <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
      </div>

      <div class="product--article">
        <?php if( $article = $data->articul ) { ?>
          <?php echo "арт. ".$article; ?>
        <?php } ?>
      </div>

      <?php if( $offers = $data->getOffers() ) { ?>
      <div class="vertical-group">
        <div class="s13 bb m3">Размеры в наличии:</div>
        <div class="product-details--sizes">
          <table style="width: 100%">
            <?php foreach(Arr::divide($offers, 2) as $part) { ?>
            <tr>
              <?php for($i = 0; $i < 2; $i++) { ?>
                <?php if( $offer = Arr::get($part, $i) ) { ?>
                  <th>
                    <?php echo Arr::get($offer->getParameter(ProductOfferParam::SIZE_UNIVERSAL), 'variant_name')?>
                  </th>
                  <td>
                    <?php if( $parameter = $offer->getParameter(ProductOfferParam::SIZE_PRODUCER) ) { ?>
                    (<?php echo $parameter['variant_name']?>)
                    <?php } ?>
                  </td>
                <?php } else { ?>
                  <th></th><td></td>
                <?php } ?>
              <?php } ?>
            </tr>
            <?php } ?>
          </table>
        </div>
      </div>
      <?php } ?>
    </div>

    <div class="product--third-col">
      <div class="product--price-block extended-m">
        <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
          <div class="product--icons">
            <div class="discount">
              <div class="discount-percent"><?php echo $economy?>%</div>
              <div class="economy">
                <div class="old-price">
                  <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
                </div>
                экономия <?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), ' руб.')?>
              </div>
            </div>
          </div>
        <?php } ?>
        <div class="group">
          <div class="price">
            <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
          </div>
          <div class="product--gift-link">
            <?php if ( true ) { // тут нужна проверка, идет ли подарок в комплекте ?>
              <a href="">+ подарок на 2 000 руб.</a>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="product-details--buttons">
        <?php echo ViewHelper::getFastOrderButton($data, array('class' => 'btn green-contour-btn h33btn wide-btn s13 uppercase one-click-btn fast-order-show-basket'), 'Купить в 1 клик');?>
        <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s19 uppercase buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
      </div>

      <div class="product-details--buttons">
        <a href="" class="btn credit-btn"><span class="inner">Кредит</span><span class="min-price">от 10 000 руб.</span></a>
        <a href="" class="btn instalments-btn"><span class="inner">Рассрочка</span><span class="min-price">от 10 000 руб.</span></a>
      </div>

      <div class="fav-compare-links">
        <?php echo $this->compare->buttonAdd($data, null, array('class' => 'product--compare-link'))?>
        <?php echo $this->favorite->buttonAdd($data, null, array('class' => 'product--fav-link'), FBasket::BT_TOGGLE)?>
      </div>
    </div>
  </div>

  <?php /* ?>
  <div class="callcenter-block">
    <div class="s19 uppercase bb half-m">Наличие товаров в магазинах</div>

    <table class="callcenter-table">
      <tr>
        <th></th>
        <th>S/39 см</th>
        <th>M/45 см</th>
        <th>L/50 см</th>
        <th>XL/55 см</th>
        <th>XXL/55 см</th>
        <th>XXXL/55 см</th>
      </tr>
      <tr>
        <td>Магазин</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
      </tr>
      <tr>
        <td>Главный (MS)</td>
        <td></td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td>Интернет-магазин</td>
        <td>2</td>
        <td>2</td>
        <td>2</td>
        <td>2</td>
        <td>2</td>
        <td>1</td>
      </tr>
      <tr>
        <td>Орджоникидзе</td>
        <td>5</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td>Поставщики (сторонние поставщики)</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
        <td>7</td>
      </tr>
    </table>
  </div>
  <?php */ ?>
</div>