<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 * @var ProductCategory[] $popularCategories
 *
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper">
  <div class="group level-1-paddings">

    <?php if( !empty($popularCategories) ) {?>
      <div class="m50">
        <h1 class="h1 bb extended-m">Популярные бренды</h1>

        <div class="group">
          <div class="main-brands m30">
            <?php foreach($popularCategories as $category) {?>
              <div class="brand js-brand">
                <div class="brand--logo js-brand-info-link"><img src="<?php echo $category->image;?>" alt="" /></div>
                <div class="brand--popup js-popup">
                  <span class="brand-popup--close js-brand-popup-close"></span>
                  <div class="brand-popup--inner">
                    <?php // для велосипедов ?>
                    <div class="brand-popup--sections">
                      <ul class="row">
                        <li class="column">
                          <ul>
                            <li><a href=""><img src="/f/product/end_2.png" alt="" />Горные</a></li>
                            <li><a href=""><img src="/f/product/gorod13.png" alt="" />Городские</a></li>
                            <li><a href=""><img src="/f/product/woman_16.png" alt="" />Женские</a></li>
                            <li><a href=""><img src="/f/product/detskie18.png" alt="" />Детские / Подростковые</a></li>
                            <li><a href=""><img src="/f/product/sklad12.png" alt="" />Складные</a></li>
                          </ul>
                        </li>
                        <li class="column">
                          <ul>
                            <li><a href=""><img src="/f/product/uni16.png" alt="" />Универсальные</a></li>
                            <li><a href=""><img src="/f/product/gonki13.png" alt="" />Гоночные</a></li>
                            <li><a href=""><img src="/f/product/electro16.png" alt="" />Электровелосипеды</a></li>
                            <li><a href=""><img src="/f/product/ucsen12.png" alt="" />Уцененные велосипеды</a></li>
                            <li><a href=""><img src="/f/product/fat8.png" alt="" />Фэт байки</a></li>
                          </ul>
                        </li>
                      </ul>
                    </div>
                    <?php // конец блока для велосипедов ?>

                    <?php /*
                    <?php // для фитнеса ?>
                    <div class="brand-popup--sections">
                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кардиотренажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Наборы для фитнеса</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Пульсометры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Скакалки</option>
                        </select>
                      </div>

                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Силовое оборудование</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                        </select>
                      </div>

                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Фитнес</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                        </select>
                      </div>

                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Железо</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                        </select>
                      </div>

                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аренда тренажеров</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                        </select>
                      </div>

                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Единоборства</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Аксессуары</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Вибромассажеры</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Виброплатформы</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастические мячи</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Гимнастический ролик</option>
                          <option value="http://sportiv16.dev.shogo.ru/bikes/brands/">Кроссфит</option>
                        </select>
                      </div>
                    </div>
                    <?php // конец блока для фитнеса ?>
                    <?php */ ?>
                    <div class="brand-popup--text">
                      <div class="s18 bb uppercase normal-m">CUBE</div>
                      <div class="normal-m s15">
                        Компания CUBE – всемирно известный производитель велосипедов и
                        аксессуаров премиум-класса. Разработка, конструирование и сборка
                        велосипедов CUBE производится в штаб-квартире и на собственном заводе
                        CUBE в немецком городе Вальдерсхоф в Баварии.
                      </div>
                      <a class="s18 blue" href="<?php echo $this->createUrl('product/category', ['partition' => $model->url, 'category' => $category->url]);?>">Все велосипеды Cube</a>
                    </div>
                  </div>
                </div>
              </div>
            <?php }?>
          </div>
        </div>
      </div>
    <?php }?>
    <div class="group">
      <div class="h2 bb normal-m">Все бренды</div>

      <ul class="alphabet-list">
        <?php foreach($categories as $letter => $data) { ?>
        <li>
          <span class="alphabet-letter"><?php echo $letter?></span>
          <ul>
            <?php foreach($data as $category) { ?>
            <li>
              <a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>">
                <?php echo $category->name?>
              </a>
            </li>
            <?php } ?>
          </ul>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>