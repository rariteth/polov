<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product">
  <div class="product--first-column">
    <a href="<?php echo $data->getUrl()?>" class="product--image">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" class="animate-image"/>
      <?php } ?>
    </a>
  </div>

  <div class="product--second-column">
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>

      <div class="product--sort">
        "Эль Кастро де Вальтуилле" Ховен, 2015
      </div>
    </div>
    <div class="product--params">
      <dl class="param">
        <dt class="product--param-name">Рейтинги критиков</dt>
        <dd class="product--param-value">
          <div class="product--tags">
            <a href="" class="tag js-ajax-overlay">BA-100 87</a>
            <a href="" class="tag js-ajax-overlay">ST 92</a>
            <a href="" class="tag js-ajax-overlay">RP 90</a>
            <a href="" class="tag js-ajax-overlay">Ещё</a>
          </div>
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Рейтинги критиков</dt>
        <dd class="product--param-value">
          <div class="product--rating">9.6</div>
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Объем</dt>
        <dd class="product--param-value">
          <div class="product--choice-param">
            <label class="item js-radio">
              375 мл
              <input type="radio" name="product-<?php echo $data->id?>-volume" />
            </label>
            <label class="item js-radio">
              500 мл
              <input type="radio" name="product-<?php echo $data->id?>-volume" />
            </label>
            <label class="item js-radio">
              750 мл
              <input type="radio" checked name="product-<?php echo $data->id?>-volume" />
            </label>
            <label class="item js-radio">
              15 000 мл
              <input type="radio" name="product-<?php echo $data->id?>-volume" />
            </label>
          </div>
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Регион:</dt>
        <dd class="product--param-value">
          Франция. Бургундия, Шабли
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Производитель:</dt>
        <dd class="product--param-value">
          Domaine du Chardannay
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Сорт винограда:</dt>
        <dd class="product--param-value">
          Шардоне
        </dd>
      </dl>
      <dl class="param">
        <dt class="product--param-name">Вино:</dt>
        <dd class="product--param-value">
          Белое, Сухое
        </dd>
      </dl>
    </div>
  </div>

  <div class="product--third-column">
    <div class="product--article"><?php echo $data->articul?></div>
    <div class="product--availability is-avail">В наличии</div>
    <div class="product--price">
      <div class="product-price--label">
        Цена
      </div>
      <div class="group">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
          <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), null)?></div>
        <?php } ?>
        <div class="price"><?php echo PriceHelper::price($data->getPrice(), null)?></div>
      </div>
      <div cpass="product-price--currency">
        руб.
      </div>
    </div>
    <div class="product--bonuses">
      +660 бонусов <a href="#" class="product--hint js-ajax-overlay"></a>
    </div>
    <div class="product--buttons">
      <?php echo $this->basket->ui->buttonAdd($data, array('В корзину', 'В корзине'), array('class' => 'product--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
      <a href="#callback-popup" class="product--fast-order-link js-overlay">Купить в 1 клик</a>
      <?php echo $this->favorite->ui->buttonAdd($data, array('', ''), array('class' => 'product--fav-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
    </div>
  </div>
</div>