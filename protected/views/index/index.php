<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 */
?>


<?php $this->renderPartial('_rotator', ['bannerList' => $bannerList])?>

<section class="about-company">
  <div class="about-company--content">
    <?php echo $this->textBlockRegister('Текст О компании на главной', '
    <div class="about-company--caption">
      Oboi-ma &mdash; лучший шоурум обоев Москвы, открыт 7 дней в неделю
    </div>
    <ul class="about-company--features">
      <li class="item">2 000 коллекций и профессиональные менеджеры к вашим услугам!</li>
      <li class="item">Располагаемся рядом с&nbsp;метро Бауманская<br> (10 минут пешком)</li>
      <li class="item">Всегда есть скидки %, рассрочка, а также кофе, чай, шоколад, Wi-Fi</li>
      <li class="item">Комната отдыха для&nbsp;клиентов с&nbsp;детьми и&nbsp;уставших выбирать обои</li>
      <li class="item">Парковка для клиентов на&nbsp;авто, поднимем шлагбаум по&nbsp;звонку</li>
      <li class="item">Подберём то, что&nbsp;нужно именно Вам!</li>
    </ul>
    ')?>
  </div>
</section>

<?php $this->renderPartial('/_features')?>

<section class="popular-categories">


  <div class="popular-categories--caption"><span>Популярные категории</span></div>
  <div class="wrapper">
  <?php echo $this->textBlockRegister('Популярные категории на главной', '
    <div class="popular-categories--list js-categories-layout">
      <a class="item item_1 item_big" href="">
        <img class="item--image" src="/i/cat-1.jpg" alt="" />
        <div class="item--name">
          Обои для&nbsp;детской
        </div>
      </a>
      <a class="item item_2" href="">
        <img class="item--image" src="/i/cat-2.jpg" alt="" />
        <div class="item--name item--name_smallfont">
          Панно и&nbsp;фотообои
        </div>
      </a>
      <a class="item item_3" href="">
        <img class="item--image" src="/i/cat-3.jpg" alt="" />
        <div class="item--name item--name_smallfont">
          Текстильные обои
        </div>
      </a>
      <a class="item item_4" href="">
        <img class="item--image" src="/i/cat-4.jpg" alt="" />
        <div class="item--name">
          Обои для&nbsp;спальни
        </div>
      </a>
      <a class="item item_5" href="">
        <img class="item--image" src="/i/cat-5.jpg" alt="" />
        <div class="item--name">
          Фрески
        </div>
      </a>
      <a class="item item_6" href="">
        <img class="item--image" src="/i/cat-6.jpg" alt="" />
        <div class="item--name">
          Недорогие обои
        </div>
      </a>
    </div>
    ')?>
  </div>
</section>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php if (!empty($popularCategories)) {?>
<section class="brands-section">
  <div class="brands-section--caption"><span>Популярные фабрики</span></div>
  <div class="wrapper">
    <div class="brands-list">
      <?php foreach($popularCategories as $category) {?>
      <a class="item" href="<?php echo $category->getUrl() ?>">
        <img src="<?php echo $category->image ?>" alt="<?php echo CHtml::encode($category->name) ?>" />
      </a>
      <?php } ?>
    </div>

    <div class="text-center">
      <a class="brands-section--more-link" href="<?php echo $this->createUrl('product/collections') ?>">Все фабрики</a>
    </div>
  </div>
</section>
<?php } ?>

<?php $this->renderPartial('/_designers')?>
