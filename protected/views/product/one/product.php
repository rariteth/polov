<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var argilla\ext\onTime\DeliveryInformation $deliveryInformation
 * @var StatisticService $statistic
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="wrapper">

    <section class="product-card__layout">
      <?php $this->renderPartial('one/_gallery', $_data_)?>
      <div class="product-card__gifts">
        <div class="product-card__gifts-caption">Ваш подарок</div>
        <div class="product-card__gifts-list gifts-list">
          <a class="item" href="" target="_blank">
            <div class="item__image">
              <img src="/f/gift-1.jpg" alt="">
            </div>
            <div class="item__content">
              <div class="item__name">
                Клей Titebond II Premium столярный 118 мл 5002
              </div>
              <div class="item__price-block">
                <div class="item__old-price">1 999 руб.</div>
                <div class="item__price">Бесплатно</div>
              </div>
            </div>
            <?php /* <div class="item__amount">x2</div> */ ?>
          </a>
          <a class="item" href="" target="_blank">
            <div class="item__image">
              <img src="/f/gift-2.jpg" alt="">
            </div>
            <div class="item__content">
              <div class="item__name">
                Кисть малярная плоская Kubis 75 мм
              </div>
              <div class="item__price-block">
                <div class="item__old-price">999 руб.</div>
                <div class="item__price">Бесплатно</div>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="product-card__main">
        <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <i class="text-hint">
              <div class="text-hint__content">
                <div class="text-container">
                  <p>
                    После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                    Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                  </p>
                  <p>
                    Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                  </p>
                </div>
              </div>
            </i>
          </div>
        <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <i class="text-hint">
              <div class="text-hint__content">
                <div class="text-container">
                  <p>
                    После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                    Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                  </p>
                  <p>
                    Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                  </p>
                </div>
              </div>
            </i>
          </div>
        <?php } else { ?>
          <div class="product-card__availability product-card__availability--avail only-small-handheld">
            В наличии
            <i class="text-hint">
              <div class="text-hint__content">
                <div class="text-container">
                  <p>
                    После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                    Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                  </p>
                  <p>
                    Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                  </p>
                </div>
              </div>
            </i>
          </div>
        <?php }?>
        <div class="product-card__main-header">
          <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <i class="text-hint">
                <div class="text-hint__content">
                  <div class="text-container">
                    <p>
                      После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                      Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                    </p>
                    <p>
                      Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                    </p>
                  </div>
                </div>
              </i>
            </div>
          <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <i class="text-hint">
                <div class="text-hint__content">
                  <div class="text-container">
                    <p>
                      После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                      Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                    </p>
                    <p>
                      Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                    </p>
                  </div>
                </div>
              </i>
            </div>
          <?php } else { ?>
            <div class="product-card__availability product-card__availability--avail not-small-handheld">
              В наличии
              <i class="text-hint">
                <div class="text-hint__content">
                  <div class="text-container">
                    <p>
                      После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
                      Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
                    </p>
                    <p>
                      Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
                    </p>
                  </div>
                </div>
              </i>
            </div>
          <?php }?>
          <div class="product-card__actions">
            <a class="item item--favorite" href=""><i class="icon"><?php echo file_get_contents(dirname(__DIR__, 4) . '/i/favorite-icon-lines.svg'); ?></i>В избранное</a>
            <a class="item item--compare" href=""><i class="icon"><?php echo file_get_contents(dirname(__DIR__, 4) . '/i/compare-icon-lines.svg'); ?></i>Сравнить</a>
            <?php // echo $this->favorite->ui->buttonAdd($model, 'В избранное', array('class' => 'product-card__favorite-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
            <?php // echo $this->compare->ui->buttonAdd($model, 'В сравнение', array('class' => 'product-card__compare-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
          </div>
          <a class="product-card__producer" href="">
            <img src="/f/alpine-floor.jpg" alt="">
          </a>
        </div>
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card__caption subcaption'))?>
        <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
        <div class="product-card__article">Артикул: <?php echo $model->getArticul(); ?></div>
        <?php $this->renderPartial('one/_commerce', $_data_);?>
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard(), 'model' => $model))?>
      </div>
    </section>

    <section class="tabs tabs--default tabs--mobile-spoilers card-tabs js-tabs">

      <ul class="tabs-nav">
        <li><a href="#description">Описание</a></li>
        <li><a href="#articles">Статьи</a></li>
        <li><a href="#delivery">Доставка</a></li>
        <li><a href="#payment">Оплата</a></li>
        <li><a href="#laying">Укладка</a></li>
        <li><a href="#warranty">Гарантии</a></li>
      </ul>

      <div class="tabs-content">

        <div class="tabs-panel mobile-spoiler js-spoiler" id="description">
          <div class="mobile-spoiler__header js-toggle-spoiler">Описание<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <p class="h3">
                Замковая каменно-полимерная плитка Alpine Floor Grand Sequoia ECO 11-1 Эвкалипт
              </p>
              <p>
                SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
              </p>
              <blockquote class="sb">
                Декор ECO 11-1 Эвкалипт реалистично имитирует фактуру ценной породы дерева серого цвета с&nbsp;синхронным тиснением в&nbsp;регистр на&nbsp;верхнем слое.
              </blockquote>
              <p class="h3">
                Это интересно!
              </p>
              <p class="sb">
                <a href="">Подробно о&nbsp;минеральной плите SPC: сравнение с&nbsp;композитной основой WPC.</a>
              </p>
              <p>&nbsp;</p>
              <p>
                Каменно-полимерная плитка Alpine Floor Grand Sequoia соответствует напольным покрытиям, которые могут использоваться как в&nbsp;коммерческих помещениях, так и&nbsp;в&nbsp;жилых помещениях. Не&nbsp;рекомендуется использовать минеральный пол на&nbsp;открытом воздухе (террасы, тротуары) или в&nbsp;помещениях, которые будут постоянно мокрыми (например, чаша бассейна или душевая). SPC винил Alpine Floor Grand Sequoia идеально подходит для использования в&nbsp;жилых помещениях, ванных комнатах, кухнях, прачечных, подсобных помещениях, а&nbsp;также в&nbsp;обычных жилых домах и&nbsp;квартирах.
              </p>
              <p class="h3">
                Технология Easy Clean: простой уход за&nbsp;полом
              </p>
              <p>
                <a class="video-placeholder" href="https://www.youtube.com/watch?v=kSWyrYhmAHo" data-fancybox>
                  <img src="/f/video-1.jpg" alt="">
                </a>
              </p>
              <p class="h3">
                Преимущества минерального пола Alpine Floor Гранд Секвойя
              </p>
              <ul class="small-text">
                <li>
                  Простой уход за&nbsp;SPC ламинатом: технология обработки поверхности Easy Clean.
                </li>
                <li>
                  Максимальный 43&nbsp;класс износостойкости. Двойной защитный слой толщиной 0,55&nbsp;мм.
                </li>
                <li>
                  Экологичность: каменно-полимерная плитка Alpine Floor производится без фталатов или формальдегидов.
                </li>
                <li>
                  Устойчив к&nbsp;воздействию бытовых химических веществ.
                </li>
                <li>
                  Простая укладка: бесклеевой механический замок.
                </li>
                <li>
                  100% водостойкость: минеральный пол не&nbsp;пропускает, не&nbsp;накапливает влагу.
                </li>
                <li>
                  Негорючий материал.
                </li>
                <li>
                  Антискользящая поверхность.
                </li>
                <li>
                  Антибактериальная обработка основания.
                </li>
                <li>
                  Подходит для жилых и&nbsp;общественных помещений с&nbsp;любыми нагрузками.
                </li>
                <li>
                  Совместимость со&nbsp;всеми видами систем теплый пол с&nbsp;увеличенной температурой нагрева поверхности.
                </li>
              </ul>
              <blockquote class="sb">
                Приглашаем вас в&nbsp;салоны &laquo;ПоловЪ&raquo; в&nbsp;Москве и&nbsp;Одинцово: посмотреть образцы каменного ламината Alpine Floor Grand Sequoia ECO 11-1&nbsp;Эвкалипт, изучить сертификаты качества, задать сопутствующие вопросы менеджеру или технологу, оформить доставку.<br>
                Также вы&nbsp;можете заказать бесплатную доставку образцов на&nbsp;дом.
              </blockquote>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="articles">
          <div class="mobile-spoiler__header js-toggle-spoiler">Статьи<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="news-list news-list--scroll js-mobile-news-slider">
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-1.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-2.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-3.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-4.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tabs-panel delivery-tab mobile-spoiler js-spoiler" id="delivery">
          <div class="mobile-spoiler__header js-toggle-spoiler">Доставка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <p class="h3">Способы получения заказа</p>
              <ul>
                <li>Доставка</li>
                <li>Самовывоз</li>
              </ul>
              <p class="h3">Стоимость, виды и&nbsp;условия доставки:</p>
              <p class="h4"><span class="orange">1.</span> Доставка курьером по&nbsp;Москве и&nbsp;Московской области</p>
              <p>Осуществляется нашим водителем-экспедитором</p>
              <p class="big-text">Условия доставки курьером по&nbsp;Москве и&nbsp;МО:</p>
              <ul>
                <li>
                  Доставка осуществляется до&nbsp;подъезда. Подъём товара водителем-экспедитором не&nbsp;осуществляется.
                </li>
                <li>
                  День доставки оговаривается с&nbsp;покупателем заранее. Если заказ размещён на&nbsp;длительное хранение, то&nbsp;желаемый день доставки оговаривается за&nbsp;3-4 рабочих дня, по&nbsp;звонку покупателя.
                </li>
                <li>
                  Время доставки. Точное время доставки не&nbsp;указывается заранее. Информацию о&nbsp;временном интервале доставки предоставляет водитель во&nbsp;время утреннего звонка в&nbsp;день доставки.
                </li>
                <li>
                  Доставка может быть осуществлена с&nbsp;Пн. по&nbsp;Пт. С&nbsp;10.00 до&nbsp;19.00. Доставка в&nbsp;выходные дни может быть осуществлена при дополнительной договоренности с&nbsp;менеджером-консультантом.
                </li>
              </ul>
              <p class="h3"><span class="orange">2.</span> Доставка в любой регион РФ</p>
              <p>Осуществляется с&nbsp;привлечением услуг транспортных компаний.</p>
              <p class="big-text sb">Условия отправки заказов в другие города РФ:</p>
              <ul>
                <li>
                  Доставка осуществляется до&nbsp;подъезда. Подъём товара водителем-экспедитором не&nbsp;осуществляется.
                </li>
                <li>
                  День доставки оговаривается с&nbsp;покупателем заранее. Если заказ размещён на&nbsp;длительное хранение, то&nbsp;желаемый день доставки оговаривается за&nbsp;3-4 рабочих дня, по&nbsp;звонку покупателя.
                </li>
                <li>
                  Время доставки. Точное время доставки не&nbsp;указывается заранее. Информацию о&nbsp;временном интервале доставки предоставляет водитель во&nbsp;время утреннего звонка в&nbsp;день доставки.
                </li>
                <li>
                  Доставка может быть осуществлена с&nbsp;Пн. по&nbsp;Пт. С&nbsp;10.00 до&nbsp;19.00. Доставка в&nbsp;выходные дни может быть осуществлена при дополнительной договоренности с&nbsp;менеджером-консультантом.
                </li>
              </ul>
              <p>&nbsp;</p>
              <p class="h3 big">Тарифная сетка доставки товаров по&nbsp;Москве и&nbsp;Московской обл.</p>
              <p>(кроме товаров для обустройства террасы)</p>
              <p class="h3 big">Доставка курьером по&nbsp;Москве и&nbsp;Московской обл.</p>
              <p>(Доставка осуществляется в&nbsp;пределах МКАД)</p>
              <hr>
              <p class="h4">В зависимости от суммы заказа</p>
              <ul>
                <li>до&nbsp;10&nbsp;тыс. руб. &mdash;&nbsp;Доставка не&nbsp;осуществляется. Только самовывоз.</li>
                <li>от&nbsp;10&nbsp;тыс. руб. до&nbsp;20&nbsp;тыс. руб. &mdash;&nbsp;1500&nbsp;руб.</li>
                <li>от&nbsp;20&nbsp;тыс. руб. до&nbsp;50&nbsp;тыс. руб. &mdash;&nbsp;1000&nbsp;руб.</li>
                <li>от&nbsp;50&nbsp;тыс. и&nbsp;выше&nbsp;&mdash; бесплатная доставка</li>
              </ul>
              <blockquote>
                <p>
                  <span class="big-text sb">Доставка курьером за&nbsp;пределы МКАД</span><br>
                  (Доставка осуществляется в&nbsp;пределах Московской области)
                </p>
                <p>
                  Тариф доставки (в&nbsp;зависимости от&nbsp;суммы заказа)<br>
                  <span class="bb orange">+45 руб. / 1 км за МКАД</span>
                </p>
              </blockquote>
              <blockquote>
                <p>
                  <span class="big-text sb">
                    Доставка курьером по&nbsp;Москве до&nbsp;любой транспортной компании для отправки в&nbsp;любой регион&nbsp;РФ
                  </span><br>
                  (Доставка осуществляется в&nbsp;пределах МКАД)
                </p>
                <p class="bb orange">500 руб.</p>
              </blockquote>
              <hr>
              <p class="h3">Стоимость доставки товаров для обустройства террасы</p>
              <p>(любая террасная доска, фасадная доска, лаги, ступени, погонажные изделия для террасной доски):</p>
              <blockquote>
                <p class="sb big-text">Стоимость доставки по&nbsp;Москве:</p>
                <ul>
                  <li>Изделия длиной до&nbsp;4&nbsp;м.п. &mdash;&nbsp;<span class="bb orange">3000&nbsp;руб.</span></li>
                  <li>Изделия длиной более 4&nbsp;м.п. &mdash;&nbsp;<span class="bb orange">3500&nbsp;руб.</span></li>
                </ul>
              </blockquote>
              <blockquote>
                <p class="sb big-text">Стоимость доставки за&nbsp;МКАД:</p>
                <ul>
                  <li>Основной тариф <span class="bb orange">+ 45&nbsp;руб за&nbsp;1&nbsp;км.</span></li>
                  <li>Услуга самовывоза отсутствует для товаров из&nbsp;раздела <span class="bb">&laquo;Обустройство террасы&raquo;</span>.</li>
                </ul>
              </blockquote>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="payment">
          <div class="mobile-spoiler__header js-toggle-spoiler">Оплата<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="payment-variants">
              <div class="item">
                <div class="item__icon">
                  <img src="/i/payment-cash.svg" alt="">
                </div>
                <div class="item__content">
                  <div class="item__caption">
                    Наличными в&nbsp;салоне и&nbsp;при доставке
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="item__icon">
                  <img src="/i/payment-card.svg" alt="">
                </div>
                <div class="item__content">
                  <div class="item__caption">
                    Банковской картой в&nbsp;салоне
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="item__icon">
                  <img src="/i/payment-cashless.svg" alt="">
                </div>
                <div class="item__content">
                  <div class="item__caption">
                    Безналичный перевод по&nbsp;реквизитам
                  </div>
                  <div class="item__text text-container">
                    Счёт может быть выставлен&nbsp;на:
                    <ul>
                      <li>физ. лицо</li>
                      <li>юр. лицо с&nbsp;НДС</li>
                      <li>юр. лицо без НДС</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="payment-tab">
              <div class="text-container small-text">
                <p class="h3">Порядок оплаты заказа:</p>
                <ul>
                  <li>
                    Предоплата 100%. Если у&nbsp;вас нет возможности оплатить заказ при получении, или ваш заказ остаётся у&nbsp;нас на&nbsp;хранении на&nbsp;длительный срок. Также полная оплата вносится при изготовлении индивидуального заказа.
                  </li>
                  <li>
                    Частичная предоплата + доплата. Размер предоплаты оговаривается индивидуально.
                  </li>
                  <li>
                    Оплата при получении. Оплатить при получении можно заказ, выполнение которого происходит в&nbsp;срок до&nbsp;1&nbsp;недели.
                  </li>
                </ul>
                <p class="h3">Способ оплаты заказа:</p>
                <ul>
                  <li>
                    Предоплата 100% в&nbsp;салоне (наличные, банковская карта) или безналичным платежом на&nbsp;реквизиты фирмы.
                  </li>
                  <li>
                    Частичная предоплата (наличные, банковская карта) + доплата при получении заказа в&nbsp;салоне (наличные, банковская карта).
                  </li>
                  <li>
                    Частичная предоплата (наличные, банковская карта) + доплата при доставке (наличные).
                  </li>
                  <li>
                    Доставка без предоплаты, оплата при получении водителю (наличные).
                  </li>
                  <li>
                    Самовывоз без предоплаты, оплата при получении в&nbsp;салоне (наличные, банковская карта).
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="tabs-panel laying-tab mobile-spoiler js-spoiler" id="laying">
          <div class="mobile-spoiler__header js-toggle-spoiler">Укладка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <p class="big-text">
                Предлагаем укладку напольных покрытий и&nbsp;уличных настилов: разработка проекта, выбор подходящих материалов и&nbsp;сопутствующих товаров, подготовка основания, монтаж. Для вас работают мастера с&nbsp;опытом решения самых разнообразных задач по&nbsp;укладке виниловых полов, террасной доски, ограждений (см. подборку <a href="">реализованных объектов</a> от&nbsp;салона &laquo;ПоловЪ&raquo;).
              </p>
              <p class="h3">Укладка винилового пола</p>
              <ul>
                <li>Демонтаж напольных покрытий.</li>
                <li>Подготовка основания, выравнивание и&nbsp;ремонт поверхности.</li>
                <li>Укладка клеевой ПВХ плитки (в&nbsp;т.&nbsp;ч. по&nbsp;диагонали).</li>
                <li>Укладка замкового винилового ламината (в&nbsp;т.&nbsp;ч. по&nbsp;диагонали).</li>
                <li>Укладка плетеного винилового пола в&nbsp;рулонах.</li>
              </ul>
              <p class="sb">
                <a href="">Полный перечень услуг по укладке, цены, порядок работ.</a>
              </p>
              <p class="h3">Монтаж террасной доски, ступеней, ограждений</p>
              <ul>
                <li>Демонтаж напольных покрытий.</li>
                <li>Подготовка основания, выравнивание и&nbsp;ремонт поверхности.</li>
                <li>Укладка клеевой ПВХ плитки (в&nbsp;т.&nbsp;ч. по&nbsp;диагонали).</li>
                <li>Укладка замкового винилового ламината (в&nbsp;т.&nbsp;ч. по&nbsp;диагонали).</li>
                <li>Укладка плетеного винилового пола в&nbsp;рулонах.</li>
              </ul>
              <p class="sb">
                <a href="">Полный перечень услуг по укладке, цены, порядок работ.</a>
              </p>
              <blockquote class="sb big-text">
                <p>
                  Профессиональные укладчики выполнят работу любой сложности быстро и&nbsp;качественно!
                </p>
                <p>
                  Просто <a href="">заполните форму для вызова укладчика</a> по&nbsp;Москве и&nbsp;Московской области.<br>
                  Мы&nbsp;свяжемся с&nbsp;вами в&nbsp;течение часа!
                </p>
              </blockquote>
            </div>
          </div>
        </div>

        <div class="tabs-panel warranty-tab mobile-spoiler js-spoiler" id="warranty">
          <div class="mobile-spoiler__header js-toggle-spoiler">Гарантии<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <p class="h3">Официальные дилеры</p>
              <p>
                Наша компания является официальным дилером всех торговых марок, представленных в&nbsp;нашем ассортименте. Все торговые марки проверены временем. Мы&nbsp;уверены в&nbsp;качестве и&nbsp;надёжности предлагаемой продукции. В&nbsp;последнее время появилась хорошая тенденция&nbsp;&mdash; всё больше поставщиков имеют в&nbsp;своём штате Технолога с&nbsp;опытом решения самых разнообразных задач по&nbsp;укладке
              </p>
              <p class="h3">Внимательность</p>
              <p>
                Внимательно читайте инструкции на&nbsp;упаковках! Так вы&nbsp;избавите себя от&nbsp;проблем, связанных с&nbsp;неправильной укладкой.
              </p>
              <p class="h3 big">Общие правила возврата товара</p>
              <ol>
                <li>
                  Возврат товара осуществляется согласно Закону о&nbsp;защите прав потребителя, <span class="orange sb">в&nbsp;течение 14&nbsp;календарных дней с&nbsp;момента отгрузки и&nbsp;подписания товарной накладной</span>. К&nbsp;возврату принимаются только невскрытые, неповреждённые, чистые упаковки.
                </li>
                <li>
                  <span class="orange sb">Претензии, связанные с внешним видом товара (товар повреждён, нарушена заводская упаковка), принимаются только в процессе приёмки товара покупателем или доверенным лицом покупателя</span>. После подписания товарной накладной товар считается принятым покупателем и претензии к внешнему виду не принимаются.
                </li>
                <li>
                  <p>
                    Вы&nbsp;вскрыли упаковку напольного или настенного покрытия, и&nbsp;вам кажется, что товар некачественный, не&nbsp;тот дизайн, или существуют какие-либо другие сомнения?<br>
                    <span class="orange sb">Не&nbsp;вскрывайте остальные упаковки!</span> Срочно позвоните нам по&nbsp;любому телефону, указанному на&nbsp;сайте, и&nbsp;сообщите о&nbsp;возникшей проблеме. Чтобы помочь вам в&nbsp;данной ситуации,<br>
                    <span class="orange sb">нам потребуется от&nbsp;вас некоторая информация&nbsp;&mdash; в&nbsp;первую очередь, фото- или видеоматериалы</span>.
                  </p>
                  <p>
                    На&nbsp;них должны присутствовать:<br>
                    &mdash;&nbsp;ярлыки с&nbsp;упаковок, а&nbsp;также серийный фабричный номер на&nbsp;обратной стороне пластины.<br>
                    &mdash;&nbsp;вероятная проблема.
                  </p>
                  <p>
                    На&nbsp;основании данных материалов мы&nbsp;сделаем вывод о&nbsp;необходимости выезда представителя нашей компании или представителя производителя к&nbsp;вам на&nbsp;объект и&nbsp;дадим рекомендации о&nbsp;дальнейших действиях. <span class="orange sb">Если подтвердится факт брака, наша компания осуществит самовывоз всей партии такого товара</span>. В&nbsp;дальнейшем по&nbsp;согласованию с&nbsp;покупателем мы&nbsp;либо возвращаем оплату, либо осуществляем замену на&nbsp;такой&nbsp;же качественный товар или товар с&nbsp;альтернативным дизайном и&nbsp;характеристиками.
                  </p>
                </li>
                <li>
                  <span class="orange sb">К&nbsp;возврату не&nbsp;принимается:</span>
                  <ul>
                    <li>товар, изготовленный по&nbsp;индивидуальному заказу.</li>
                    <li>клея, лаки, масла и&nbsp;прочая химия.</li>
                  </ul>
                </li>
              </ol>
              <p class="h3 big">Оформление возврата лишнего товара</p>
              <p>
                <span class="orange sb">Что делать, если возврат осуществляется из&nbsp;другого города?</span> Возможны два варианта:
                <ul>
                  <li>транспортные расходы, связанные с&nbsp;возвратом качественного товара, оплачиваются покупателем</li>
                  <li>транспортные расходы, связанные с&nbsp;возвратом некачественного товара, оплачиваются продавцом или производителем.</li>
                </ul>
              </p>
            </div>
          </div>
        </div>

      </div>

    </section>

    <section class="vitrine-section">
      <div class="vitrine-section__caption subcaption">Аналоги</div>
      <div class="vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider">
        <?php for ($i = 0; $i < 8; $i++) {?>
          <div class="product">
            <a class="product__image" href="">
              <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
            </a>
            <div class="product__icons action-icons">
              <?php if ($i == 0) {?>
                <div class="item item--gift"></div>
                <div class="item item--samples"></div>
                <div class="item item--spc"></div>
              <?php } else if ($i == 1) {?>
                <div class="item item--floor"></div>
                <div class="item item--plinth"></div>
              <?php } else if ($i == 2) {?>
                <div class="item item--discount">-5%</div>
                <div class="item item--spc"></div>
              <?php } ?>
            </div>
            <div class="product__name">
              <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
            </div>
            <div class="product__description">
              122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
            </div>
            <div class="product__footer">
              <div class="product__price">
                <div class="old-price">2 999 руб.</div>
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /м&sup2;
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

    <section class="vitrine-section">
      <div class="vitrine-section__caption subcaption">Сопутствующие товары</div>
      <div class="vitrine vitrine--one-line vitrine--handheld-scroll js-mobile-vitrine-slider">
        <?php for ($i = 0; $i < 4; $i++) {?>
          <div class="product">
            <a class="product__image" href="">
              <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
            </a>
            <div class="product__icons action-icons">
              <?php if ($i == 0) {?>
                <div class="item item--gift"></div>
                <div class="item item--samples"></div>
                <div class="item item--spc"></div>
              <?php } else if ($i == 1) {?>
                <div class="item item--floor"></div>
                <div class="item item--plinth"></div>
              <?php } else if ($i == 2) {?>
                <div class="item item--discount">-5%</div>
                <div class="item item--spc"></div>
              <?php } ?>
            </div>
            <div class="product__name">
              <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
            </div>
            <div class="product__description">
              122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
            </div>
            <div class="product__footer">
              <div class="product__price">
                <div class="old-price">2 999 руб.</div>
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /м&sup2;
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
