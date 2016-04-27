<?php
/**
 * @var IndexController $this
 * @var array $_data_
 */
?>

<?php $this->renderPartial('_rotator', $_data_)?>

<div class="wrapper level-1-paddings">
  <div class="h3 uppercase normal-m">Акции и скидки</div>

  <div class="actions-block normal-m">
    <div class="action">
      <div class="action--first-col">
        <a href=""><img src="/f/product/product-1.jpg" alt="" /></a>
        <div class="action--discount">
          13%
          <div class="economy">
            экономия<br />100 000 руб.
          </div>
        </div>
      </div>

      <div class="action--second-col">
        <div class="ll s12 m3">арт. 32323</div>
        <div class="action--name">
          <a href="">Велосипед Schwinn HEAVY DUTI (2014)</a>
        </div>
        <div class="action--description">
          <p>
            Крылья, динамо-втулка и фонари в комплекте
          </p>
          <p>
            Надежное оборудование Shimano
          </p>
          <p>
            Легкая алюминиевая рама
          </p>
        </div>
        <div class="action--price-block">
          <div class="normal-m">
            <span class="old-price">320 500 <span class="currency">руб.</span></span>
            <span class="price">229 500 <span class="currency">руб.</span></span>
          </div>
          <a href="" class="btn gray-btn h33btn p15btn s14 uppercase ll">Подробнее</a>
        </div>
      </div>

      <div class="action--third-col">
        <div class="action--name">
          <a href="">Джерси CUBE Roundneck</a>
        </div>
        <div class="action--bonus-image">
          <a href=""><img src="/f/product/product-2.jpg" alt="" /></a>
        </div>
        <div class="blue uppercase bb s18 text-center">в подарок!</div>
      </div>
    </div>

    <div class="action">
      <div class="action--first-col">
        <a href=""><img src="/f/product/product-3.jpg" alt="" /></a>
        <div class="action--discount">
          13%
          <div class="economy">
            экономия<br />100 000 руб.
          </div>
        </div>
      </div>

      <div class="action--second-col">
        <div class="ll s12 m3">арт. 32323</div>
        <div class="action--name">
          <a href="">Джерси CUBE Jersey Basic Men L/S Teamline</a>
        </div>
        <div class="action--description">
          <p>
            Командная джерси CUBE с длинным рукавом. Три кармана на спине + дополнительный
            карман на «молнии». Основная молния – непрерывная Материал: 90% Полиэстер, 10%
            Эластан
          </p>
        </div>
        <div class="action--price-block">
          <div class="normal-m">
            <span class="old-price">320 500 <span class="currency">руб.</span></span>
            <span class="price">229 500 <span class="currency">руб.</span></span>
          </div>
          <a href="" class="btn gray-btn h33btn p15btn s14 uppercase ll">Подробнее</a>
        </div>
      </div>

      <div class="action--third-col">
        <div class="action--name">
          <a href="">Комплект Mizumi Pit-Stop</a>
        </div>
        <div class="action--bonus-image">
          <a href=""><img src="/f/product/product-4.jpg" alt="" /></a>
        </div>
        <div class="blue uppercase bb s18 text-center">в подарок!</div>
      </div>
    </div>
  </div>

  <div class="nofloat">
    <a href="" class="btn gray-contour-btn h36btn p12btn s20 fr">Все акции и скидки</a>
  </div>
</div>

<?php if($this->beginCache('index/showcase', array('duration' => 0))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<div class="hr1"></div>
<div class="text-container big-paddings dark-grey">
  <?php echo $this->textBlockRegister('Текст на главной')?>
</div>
<div class="hr1 m20"></div>