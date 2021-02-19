<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="info-page__caption caption">
      <?php echo Yii::app()->meta->setHeader('Наши услуги')?>
    </h1>

    <?php echo $model->content?>

    <div class="services-list services-list--full">
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-1.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Укладка напольных покрытий</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="1" href="#service-order">Заказать</a>
            <button class="item__more-button js-toggle-service-details">Подробнее <i class="icon"></i></button>
          </div>
        </div>
      </div>
      <div class="item-details">
        <div class="text-container">
          <p class="h1">Укладка</p>
          <p>
            Производители виниловых напольных покрытий непрерывно совершенствуют продукцию, в&nbsp;том числе предельно упрощая монтаж. Однако, даже имея подробную инструкцию, укладка ПВХ плитки на&nbsp;пол&nbsp;&mdash; достаточно сложная процедура с&nbsp;множеством нюансов, которые может учесть только опытный мастер. При этом самое важное&nbsp;&mdash; тщательная подготовка основания: малейшие изъяны будут видны на&nbsp;финишном виниловом покрытии пола.
          </p>
          <blockquote>
            Мы&nbsp;предлагаем <span class="bb">услуги по&nbsp;монтажу виниловых покрытий с&nbsp;подготовкой основания.</span> Укладкой занимаются опытные профессионалы, рабочий процесс отлажен.<br>
            Мастера выезжают в&nbsp;любое удобное для вас время по&nbsp;Москве и&nbsp;населенным пунктам Московской области.
          </blockquote>
          <p class="h2">Стоимость укладки ПВХ плитки</p>
          <p>
            Цены на&nbsp;укладку кварцвиниловой плитки и&nbsp;подготовительные работы рассчитываются за&nbsp;квадратный метр. При этом на&nbsp;стоимость влияет площадь помещения, качество основания и&nbsp;способ монтажа (на&nbsp;клей или плавающий пол). В&nbsp;таблице приведены актуальные цены на&nbsp;работу в&nbsp;Москве и&nbsp;Московской области без учета стоимости напольного покрытия.
          </p>
          <p>&nbsp;</p>
          <table class="table">
            <tr>
              <th colspan="2">Подготовительные работы</th>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб. / м2</td>
            </tr>
            <tr>
              <td>Демонтаж (в зависимости от типа покрытия и сложности)</td>
              <td class="bb">от 150 руб. / м2</td>
            </tr>
            <tr>
              <td>Ремонт трещин и выбоин в основании</td>
              <td class="bb">Договорная</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
          </table>
          <p>&nbsp;</p>
          <table class="table">
            <tr>
              <th colspan="2">Цены на укладку виниловых покрытий</th>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб. / м2</td>
            </tr>
            <tr>
              <td>Демонтаж (в зависимости от типа покрытия и сложности)</td>
              <td class="bb">от 150 руб. / м2</td>
            </tr>
            <tr>
              <td>Ремонт трещин и выбоин в основании</td>
              <td class="bb">Договорная</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
          </table>
          <p>&nbsp;</p>
          <p class="h3">Стандартный порядок работ</p>
          <ul>
            <li>
              <span class="bb">
                Оформление заявки.
              </span><br>
              Оставить заявку на&nbsp;укладку ПВХ плитки можно по&nbsp;телефону, онлайн на&nbsp;сайте или в&nbsp;<a href="">одном из&nbsp;наших салонов</a>.
            </li>
            <li>
              <span class="bb">
                Выезд замерщика.
              </span><br>
              После согласования деталей на&nbsp;объект в&nbsp;утвержденное время выезжает наш специалист, который проводит необходимые замеры и&nbsp;оценивает фронт работ.
            </li>
            <li>
              <span class="bb">
                Составление финансовой сметы.
              </span><br>
              На&nbsp;основе полученной от&nbsp;замерщика информации составляется финансовый просчет и&nbsp;назначаются сроки выполнения работ.
            </li>
            <li>
              <span class="bb">
                Подготовка.
              </span><br>
              Монтаж ПВХ плитки начинается с&nbsp;подготовки основания и&nbsp;демонтажа старого напольного покрытия, если это необходимо.
            </li>
            <li>
              <span class="bb">
                Укладка виниловой плитки.
              </span><br>
              На&nbsp;подготовленное основание укладывается кварцвиниловая плитка. В&nbsp;зависимости от&nbsp;объема и&nbsp;местонахождения объекта работа занимает 1-2&nbsp;дня.
            </li>
            <li>
              <span class="bb">
                Укладка виниловой плитки.
              </span><br>
              На&nbsp;подготовленное основание укладывается кварцвиниловая плитка. В&nbsp;зависимости от&nbsp;объема и&nbsp;местонахождения объекта работа занимает 1-2&nbsp;дня.
            </li>
            <li>
              <span class="bb">
                Сдача объекта.
              </span><br>
              После завершения монтажа выполняется уборка и&nbsp;вывоз строительного мусора.
            </li>
          </ul>
          <blockquote>
            <p>
              Профессиональные укладчики выполнят работу любой сложности быстро и&nbsp;качественно!
            </p>
            <p>
              Просто <a href="#service-order" class="js-scroll-to js-select-service" data-service="1">заполните форму для вызова укладчика</a> по&nbsp;Москве и&nbsp;Московской области.<br>
              Мы&nbsp;свяжемся с&nbsp;вами в&nbsp;течение часа!
            </p>
          </blockquote>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-4.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Монтаж террасной доски, ступеней, ограждений из&nbsp;ДПК</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="2" href="#service-order">Заказать</a>
            <button class="item__more-button js-toggle-service-details">Подробнее <i class="icon"></i></button>
          </div>
        </div>
      </div>
      <div class="item-details">
        <div class="text-container">
          <p class="h1">Монтаж</p>
          <p>
            Производители виниловых напольных покрытий непрерывно совершенствуют продукцию, в&nbsp;том числе предельно упрощая монтаж. Однако, даже имея подробную инструкцию, укладка ПВХ плитки на&nbsp;пол&nbsp;&mdash; достаточно сложная процедура с&nbsp;множеством нюансов, которые может учесть только опытный мастер. При этом самое важное&nbsp;&mdash; тщательная подготовка основания: малейшие изъяны будут видны на&nbsp;финишном виниловом покрытии пола.
          </p>
          <blockquote>
            Мы&nbsp;предлагаем <span class="bb">услуги по&nbsp;монтажу виниловых покрытий с&nbsp;подготовкой основания.</span> Укладкой занимаются опытные профессионалы, рабочий процесс отлажен.<br>
            Мастера выезжают в&nbsp;любое удобное для вас время по&nbsp;Москве и&nbsp;населенным пунктам Московской области.
          </blockquote>
          <p class="h2">Стоимость укладки ПВХ плитки</p>
          <p>
            Цены на&nbsp;укладку кварцвиниловой плитки и&nbsp;подготовительные работы рассчитываются за&nbsp;квадратный метр. При этом на&nbsp;стоимость влияет площадь помещения, качество основания и&nbsp;способ монтажа (на&nbsp;клей или плавающий пол). В&nbsp;таблице приведены актуальные цены на&nbsp;работу в&nbsp;Москве и&nbsp;Московской области без учета стоимости напольного покрытия.
          </p>
          <p>&nbsp;</p>
          <table class="table">
            <tr>
              <th colspan="2">Подготовительные работы</th>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб. / м2</td>
            </tr>
            <tr>
              <td>Демонтаж (в зависимости от типа покрытия и сложности)</td>
              <td class="bb">от 150 руб. / м2</td>
            </tr>
            <tr>
              <td>Ремонт трещин и выбоин в основании</td>
              <td class="bb">Договорная</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
          </table>
          <p>&nbsp;</p>
          <table class="table">
            <tr>
              <th colspan="2">Цены на укладку виниловых покрытий</th>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб. / м2</td>
            </tr>
            <tr>
              <td>Демонтаж (в зависимости от типа покрытия и сложности)</td>
              <td class="bb">от 150 руб. / м2</td>
            </tr>
            <tr>
              <td>Ремонт трещин и выбоин в основании</td>
              <td class="bb">Договорная</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
            <tr>
              <td>Грунтовка поверхности</td>
              <td class="bb">50 руб./м2</td>
            </tr>
          </table>
          <p>&nbsp;</p>
          <p class="h3">Стандартный порядок работ</p>
          <ul>
            <li>
              <span class="bb">
                Оформление заявки.
              </span><br>
              Оставить заявку на&nbsp;укладку ПВХ плитки можно по&nbsp;телефону, онлайн на&nbsp;сайте или в&nbsp;<a href="">одном из&nbsp;наших салонов</a>.
            </li>
            <li>
              <span class="bb">
                Выезд замерщика.
              </span><br>
              После согласования деталей на&nbsp;объект в&nbsp;утвержденное время выезжает наш специалист, который проводит необходимые замеры и&nbsp;оценивает фронт работ.
            </li>
            <li>
              <span class="bb">
                Составление финансовой сметы.
              </span><br>
              На&nbsp;основе полученной от&nbsp;замерщика информации составляется финансовый просчет и&nbsp;назначаются сроки выполнения работ.
            </li>
            <li>
              <span class="bb">
                Подготовка.
              </span><br>
              Монтаж ПВХ плитки начинается с&nbsp;подготовки основания и&nbsp;демонтажа старого напольного покрытия, если это необходимо.
            </li>
            <li>
              <span class="bb">
                Укладка виниловой плитки.
              </span><br>
              На&nbsp;подготовленное основание укладывается кварцвиниловая плитка. В&nbsp;зависимости от&nbsp;объема и&nbsp;местонахождения объекта работа занимает 1-2&nbsp;дня.
            </li>
            <li>
              <span class="bb">
                Укладка виниловой плитки.
              </span><br>
              На&nbsp;подготовленное основание укладывается кварцвиниловая плитка. В&nbsp;зависимости от&nbsp;объема и&nbsp;местонахождения объекта работа занимает 1-2&nbsp;дня.
            </li>
            <li>
              <span class="bb">
                Сдача объекта.
              </span><br>
              После завершения монтажа выполняется уборка и&nbsp;вывоз строительного мусора.
            </li>
          </ul>
          <blockquote>
            <p>
              Профессиональные укладчики выполнят работу любой сложности быстро и&nbsp;качественно!
            </p>
            <p>
              Просто <a href="#service-order" class="js-scroll-to js-select-service" data-service="1">заполните форму для вызова укладчика</a> по&nbsp;Москве и&nbsp;Московской области.<br>
              Мы&nbsp;свяжемся с&nbsp;вами в&nbsp;течение часа!
            </p>
          </blockquote>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-5.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Просчет материалов для обустройства террасы</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="3" href="#service-order">Заказать</a>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-2.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Выезд менеджера с&nbsp;образцами</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="4" href="#service-order">Заказать</a>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-3.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Услуги дизайнера</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="5" href="#service-order">Заказать</a>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-6.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Доставка напольных покрытий</div>
          <div class="item__footer">
            <a class="item__order-button js-scroll-to js-select-service" data-service="6" href="#service-order">Заказать</a>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        $('.js-toggle-service-details').click(function() {
          $(this).closest('.item').toggleClass('is-expanded');
        });
      });
    </script>

    <p>&nbsp;</p>
    <p>&nbsp;</p>

    <?php $this->renderPartial('_form_services', $_data_);?>

  </div>

</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
