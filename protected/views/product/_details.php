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
    <div class="product-details--features">
      <span class="feature">
        <img src="/f/images/feature-1.png" alt="" />
      </span>
      <span class="feature">
        <img src="/f/images/feature-2.png" alt="" />
      </span>
      <span class="feature">
        <img src="/f/images/feature-3.png" alt="" />
      </span>
      <span class="feature">
        <img src="/f/images/feature-4.png" alt="" />
      </span>
      <span class="feature">
        <img src="/f/images/feature-5.png" alt="" />
      </span>
      <span class="feature">
        <img src="/f/images/feature-6.png" alt="" />
      </span>
    </div>

    <div class="product-details--description-block">
      <a href="<?php echo $data->getUrl()?>" class="vertical-group product--image">
        <?php if( $image = $data->getImage() ) { ?>
          <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
        <?php } ?>
      </a>

      <div class="vertical-group product-details--description">
        <p>Крылья, динамо-втулка и фонари в комплекте</p>
        <p>Надежное оборудование Shimano</p>
        <p>Легкая алюминиевая рама</p>
      </div>

      <div class="vertical-group product-details--delivery">
        <p>Бесплатная доставка в пределах<br />МКАД: <a href="">завтра</a></p>
        <p><a href="">За МКАД или в регионы</a></p>
      </div>
    </div>
  </div>

  <div class="product-details--right">
    <div class="vertical-group">
      <div class="s13 bb m3">Размеры в наличии:</div>
      <div class="product-details--sizes">
        <table>
          <tr>
            <th>24"</th>
            <td>(197-207 см),</td>
            <th>22"</th>
            <td>(185-200 см),</td>
          </tr>
          <tr>
            <th>20"</th>
            <td>(175-190 см),</td>
            <th>18"</th>
            <td>(165-180 см),</td>
          </tr>
          <tr>
            <th>17"</th>
            <td>(155-170 см),</td>
            <th>16"</th>
            <td>(145-160 см)</td>
          </tr>
        </table>
      </div>
    </div>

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
          <div class="product--gift-link">
            <?php if ( true ) { // тут нужна проверка, идет ли подарок в комплекте ?>
              <a href="">+ подарок на 2 000 руб.</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <div class="vertical-group">
      <div class="product-details--buttons">
        <?php echo $this->basket->buttonFastOrder($data, 'Купить в 1 клик', array('class' => 'btn green-contour-btn h33btn s13 uppercase one-click-btn fl'), array(
          'url' => $data->getUrl(),
          'price' => PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>'),
          'img' => $data->getImage()->pre,
          'name' => $data->name
        ))?>

        <?php echo $this->basket->buttonAdd($data, array('Купить', 'В корзине'), array('class' => 'btn green-btn h33btn s19 uppercase buy-btn fr', 'href' => $this->createUrl('order/firstStep')))?>
      </div>
      <div class="product-details--buttons">
        <a href="" class="btn credit-btn"><span class="inner">Кредит</span><span class="min-price">от 10 000 руб.</span></a>
        <a href="" class="btn instalments-btn"><span class="inner">Рассрочка</span><span class="min-price">от 10 000 руб.</span></a>
      </div>
    </div>

    <div class="vertical-group">
      <a href="<?php echo $data->getUrl()?>" class="s18">Перейти в карточку товара</a>
    </div>
  </div>
</div>