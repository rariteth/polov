<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <form action="<?php echo ($this->createUrl('search/index'))?>" method="get" class="form search-results-form normal-m">
    <?php $this->widget('PredictiveSearchWidget', array(
      'name' => 'text',
      'url' => $this->createUrl('search/predictive'),
      'value' => $query,
      'htmlOptions' => array(
        'class' => 'inp search-inp',
        'title' => 'Поиск товара...',
        'placeholder' => 'Поиск товара...',
      )));
    ?>
    <input type="submit" value="Найти" class="btn blue-btn search-btn h35btn s17 light">
  </form>
</div>

<div class="light-gray-body normal-m">
  <div class="wrapper level-1-paddings" style="padding-top: .5rem">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Результаты поиска')?></h1>

    <?php if( !empty($data) ) {?>
      <section class="product-results">

        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine normal-m',
          'pagerCssClass' => 'pager fr pager-negative-offset',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => new FArrayDataProvider($data, array(
            'pagination' => array(
              'pageSize' => 10,
            ))),
          'template' => '<div class="sort-block group">{pager}</div>{items}<div class="sort-block sort-block-bottom group normal-m"></div>',
          'itemView' => '/product/_product_block',
          'pager' => array(
            'class' => 'FLinkPager',
            'maxButtonCount' => 10,
          )));
        ?>

      </section>

    <?php } else { ?>
      <div class="wrapper level-1-paddings no-overflow">
        <div class="nofloat m20"></div>
        <p class="normal-m">По запросу <span class="bb"><?php echo(CHtml::encode($query))?></span> ничего не найденно.</p>
      </div>
    <?php } ?>
  </div>
</div>

<section class="articles-results">
  <div class="wrapper level-1-paddings">
    <div class="s30 normal-m">Новости, обзоры и статьи по запросу <span class="bb"><?php echo(CHtml::encode($query))?></span></div>
    <hr class="normal-m" />

    <div class="normal-m">
      <div class="s24 half-m mobile-m0">Обзор модельного ряда велосипедов <span class="bb">CUBE</span> в Sportiv</div>

      <div class="text-container review-text-container normal-m">
        <a href="" class="product-card--review-image">
          <img src="/f/images/review-1.jpg" alt="">
        </a>
        <p>
          Самый главный и самый лучший продукт Kona. Я рад и горд, что купил его с такой
          большой скидкой. Они воплотили все мои мечты в этот трактор. Самые лучшие покрышки
          и обода, Schwinn Cruiser One Womens 2015 года разработан специально для женщин.
          В классе круизеров это начальная модель, которая предназначена для комфортного и
          удобного передвижения в условиях города и ровных дорог. Велосипед простой и удобный
          в управлении, без переключения передач. Бренд Schwinn основывается на традиционных
          и классических идеях, представленных в современном, улучшенном варианте. Модель
          доступна в трех цветах.
        </p>
        <p>
          Преимущества модели:
        </p>
        <ul>
          <li>
            Прочная стальная рама была создана с учетом особенностей, благодаря которым
            женщины чувствуют себя в седле более уверенно и естественно.
          </li>
          <li>
            Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят
            для городских и пригородных условий.
          </li>
          <li>
            Тормоз задний ножной, 1-скоростной режим. Это добавляет велосипеду надежность и
            простоту в использовании.
          </li>
          <li>
            Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с
            регулируемым подъемом, благодаря чему велосипед имеет повышенную
            комфортабельность.
          </li>
          <li>
            Модель оснащена длинными крыльями, подножкой, защитой цепи и педалями с
            отражателями.
          </li>
        </ul>
      </div>

      <div class="text-right">
        <a href="" class="btn gray-contour-btn h36btn p12btn more-btn s20">Читать дальше</a>
      </div>
    </div>
    <hr class="normal-m" />

    <div class="normal-m">
      <div class="s24 half-m mobile-m0"><span class="bb">CUBE</span> 2017 уже едет</div>

      <div class="text-container review-text-container normal-m">
        <p>
          Самый главный и самый лучший продукт Kona. Я рад и горд, что купил его с такой
          большой скидкой. Они воплотили все мои мечты в этот трактор. Самые лучшие покрышки
          и обода, Schwinn Cruiser One Womens 2015 года разработан специально для женщин.
          В классе круизеров это начальная модель, которая предназначена для комфортного и
          удобного передвижения в условиях города и ровных дорог. Велосипед простой и удобный
          в управлении, без переключения передач. Бренд Schwinn основывается на традиционных
          и классических идеях, представленных в современном, улучшенном варианте. Модель
          доступна в трех цветах.
        </p>
        <p>
          Преимущества модели:
        </p>
        <ul>
          <li>
            Прочная стальная рама была создана с учетом особенностей, благодаря которым
            женщины чувствуют себя в седле более уверенно и естественно.
          </li>
          <li>
            Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят
            для городских и пригородных условий.
          </li>
          <li>
            Тормоз задний ножной, 1-скоростной режим. Это добавляет велосипеду надежность и
            простоту в использовании.
          </li>
          <li>
            Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с
            регулируемым подъемом, благодаря чему велосипед имеет повышенную
            комфортабельность.
          </li>
          <li>
            Модель оснащена длинными крыльями, подножкой, защитой цепи и педалями с
            отражателями.
          </li>
        </ul>
      </div>

      <div class="text-right">
        <a href="" class="btn gray-contour-btn h36btn p12btn more-btn s20">Читать дальше</a>
      </div>
    </div>
    <hr class="normal-m" />

  </div>
</section>

<section class="video-results normal-m">
  <div class="wrapper level-1-paddings">
    <div class="s30 normal-m">Видео по запросу <span class="bb"><?php echo(CHtml::encode($query))?></span></div>
  </div>

  <div class="video-list level-1-paddings">
    <div class="group">
      <div class="half-width">
        <div class="group">
          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=g8yJ2TZOank" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/g8yJ2TZOank/hqdefault.jpg)"></a>
            </div>
          </div>

          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=gSROtyg2Smk" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/gSROtyg2Smk/hqdefault.jpg)"></a>
            </div>
          </div>

          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=h9VJKCKaYAk" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/h9VJKCKaYAk/hqdefault.jpg)"></a>
            </div>
          </div>
        </div>
      </div>

      <div class="half-width">
        <div class="group">
          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=UsW2W3zI86c" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/UsW2W3zI86c/hqdefault.jpg)"></a>
            </div>
          </div>

          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=RDHdHYyKDms" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/RDHdHYyKDms/hqdefault.jpg)"></a>
            </div>
          </div>

          <div class="third-width">
            <div class="video">
              <a href="http://www.youtube.com/watch?v=Q-m0U3HtzMY" class="video--preview-link js-zoom" style="background-image: url(https://i.ytimg.com/vi/Q-m0U3HtzMY/hqdefault.jpg)"></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
