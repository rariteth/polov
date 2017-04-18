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
        <img src="/i/sp.gif" alt="<?php echo $data->getHeader()?>" class="js-animate-image js-lazy-pic" data-src="<?php echo $image->pre?>" />
      <?php } ?>
    </a>
  </div>

  <div class="product--second-column">
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>

      <?php if( $data->alt_name ) {?>
        <div class="product--sort">
          <?php echo $data->alt_name;?>
        </div>
      <?php }?>
    </div>
    <div class="product--params">
      <?php if( PriceHelper::isNotEmpty($data->rating) ) {?>
        <dl class="param">
          <dt class="product--param-name">Рейтинги критиков</dt>
          <dd class="product--param-value">
            <div class="product--rating"><?php echo $data->rating;?></div>
          </dd>
        </dl>
      <?php }?>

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

      <?php if( $region = VineHelper::getParameterRegion($data) ) {?>
        <dl class="param">
          <dt class="product--param-name">Регион:</dt>
          <dd class="product--param-value">
            <a href="#"><?php echo $region;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php if( $data->category ) {?>
        <dl class="param">
          <dt class="product--param-name">Бренд:</dt>
          <dd class="product--param-value">
            <a href="#"><?php echo $data->category->name;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php foreach($data->getParametersLine() as $parameter) {?>
        <dl class="param">
          <dt class="product--param-name"><?php echo $parameter->name;?>:</dt>
          <dd class="product--param-value">
            <a href="#"><?php echo $parameter->value;?></a>
          </dd>
        </dl>
      <?php }?>
    </div>
  </div>

  <div class="product--third-column">
    <div class="product--article"><?php echo $data->articul?></div>
    <?php if( $data->dump ) {?>
      <div class="product--availability is-avail">В наличии</div>
    <?php }?>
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
    <?php /*
    <div class="product--bonuses">
      +660 бонусов <a href="#" class="product--hint js-ajax-overlay"></a>
    </div>
    */?>
    <div class="product--buttons">
      <?php echo $this->basket->ui->buttonAdd($data, array('В корзину', 'В корзине'), array('class' => 'product--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
      <a href="#callback-popup" class="product--fast-order-link js-overlay">Купить в 1 клик</a>
      <?php echo $this->favorite->ui->buttonAdd($data, array('', ''), array('class' => 'product--fav-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
    </div>
  </div>

  <div class="product--extra-column">
    <div class="group fit-to-group">
      <div class="group--caption">Подходит к:</div>
      <div class="group--body">
        <div class="item category-1">жареное красное мясо</div>
        <div class="item category-2">зрелые/выдержанные сыры</div>
        <div class="item category-3">клубника/земляника</div>
        <div class="item category-4">морепродукты/дары моря</div>
        <div class="item category-5">фруктовый сок</div>
        <div class="item category-6">хлеб</div>
        <div class="item category-7">овощи</div>
        <div class="item category-8">кондитерские изделия</div>
        <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
      </div>
    </div>

    <div class="group taste-group">
      <div class="group--caption">Вкус:</div>
      <div class="group--body"">
        <div class="item">Насыщенный/интенсивный</div>
        <div class="item">Восточные сладости</div>
        <div class="item">Заспиртованная вишня</div>
        <div class="item">Изысканный/элегантный</div>
        <div class="item">Мед</div>
        <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
      </div>
    </div>
  </div>
</div>