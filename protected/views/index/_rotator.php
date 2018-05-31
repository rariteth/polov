<?php
/**
 * @var IndexController $this
 * @var Banner[]|array $rotator
 */
?>

<?php /* if( !empty($banners) ) { ?>
  <div class="main-rotator js-slideshow">
    <?php foreach($banners as $banner) { ?>
      <div class="item" style="<?php echo ($banner->image ? ' background-image: url(\''.$banner->image.'\');' : '')?>">
        <div class="wrapper">
          <?php echo $banner->code;?>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } */ ?>

<section class="main-rotator-container">
  <div class="main-rotator js-slideshow">
    <div class="item" style="background-image: url(/i/catalogue-teaser.jpg)">
      <div class="wrapper">
        <div class="item--caption">
          110 356 уникальных дизайнов обоев
        </div>
        <div class="item--text">
          с доставкой по Москве и всей России
        </div>
        <a class="item--link" href="">В каталог</a>
      </div>
    </div>
  </div>

  <div class="side-rotator js-slideshow">
    <a class="item" href="">
      <div class="item--caption">Лучшее предложение дизайнерам</div>
      <div class="item--text">
        <ul>
          <li>Широкий ассортимент продукции для интерьерных решений</li>
          <li>Гибкую систему скидок</li>
          <li>Удобные варианты оплаты</li>
        </ul>
      </div>
      <div class="item--link">&nbsp;</div>
    </a>
  </div>
</section>
