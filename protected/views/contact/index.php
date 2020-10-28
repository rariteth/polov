<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="contact-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="contact-page__caption subcaption"><?php echo Yii::app()->meta->setHeader('Контакты')?></h1>
  </div>

  <div class="contact-page__map">
    <div class="map" id="moscow-map"></div>
    <script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>
    <script>
      var IS_MOBILE = navigator.userAgent.match(/(iPad)|(iPhone)|(iPod)|(android)|(webOS)/i) !== null;
      ymaps.ready(function() {
        var map = new ymaps.Map('moscow-map', {
          center: $(window).width() > 480 ? [55.712431, 37.210293] : [55.642431, 37.295293],
          zoom: $(window).width() > 1024 ? 11 : 10,
          controls: ['zoomControl', 'typeSelector', 'geolocationControl', 'trafficControl', 'routeEditor']
        });

        map.behaviors.disable('scrollZoom');

        if (IS_MOBILE) {
          map.behaviors.disable('drag');
        }

        var placemarks = [];
        placemarks.push(new ymaps.Placemark([55.712431, 37.420293], {
            balloonContentBody: 'Контакты магазина'
          }, {
            iconLayout: 'default#image',
            iconImageHref: '/i/map-mark.svg',
            iconImageSize: [81,101],
            iconImageOffset: [-80, 0],
            iconImageShape: null,
            // balloonPanelMaxMapArea: 'Infinity',
            // balloonPanelMaxHeightRatio: $(window).width() > 480 ? .85 : .5,
            shopId: 'moscow'
        }));
        placemarks.push(new ymaps.Placemark([55.664588, 37.284459], {
            balloonContentBody: 'Контакты магазина'
          }, {
            iconLayout: 'default#image',
            iconImageHref: '/i/map-mark.svg',
            iconImageSize: [81,101],
            iconImageOffset: [-80, 0],
            iconImageShape: null,
            // balloonPanelMaxMapArea: 'Infinity',
            // balloonPanelMaxHeightRatio: $(window).width() > 480 ? .85 : .5,
            shopId: 'odintsovo'
        }));

        $.map(placemarks, function(placemark) {
          // placemark.events.add('balloonopen', function(e) {
          //   e.get('target').options.set('iconImageHref', '/i/map-mark-active.svg');
          //   $('.js-balloon-slider').each(function() {
          //     $(this).slick({
          //       slidesToShow: 3,
          //       slidesToScroll: 1,
          //       infinite: false,
          //       dots: false,
          //       arrows: true
          //     });
          //   });
          // }).add('balloonclose', function(e) {
          //   e.get('target').options.set('iconImageHref', '/i/map-mark.svg');
          // });

          var id = placemark.options.get('shopId');

          $('.js-show-on-map[data-id="' + id + '"]').click(function() {
            // placemark.balloon.open();
            // $(window).scrollTo('.tabs-content', { duration: 200, offset: -$('.header').height() });
          });

          map.geoObjects.add(placemark);
        });
      });
    </script>

    <div class="wrapper">
      <div class="contact-page__panel">
        <div class="tabs contact-tabs tabs--default tabs--small js-tabs">
          <ul class="tabs-nav">
            <li><a class="js-show-on-map" data-id="moscow" href="#moscow-tab">Москва</a></li>
            <li><a class="js-show-on-map" data-id="odintsovo" href="#odintsovo-tab">Одинцово</a></li>
          </ul>
          <div class="tabs-content">
            <div class="tabs-panel" id="moscow-tab">
              <div class="contact-group">
                <div class="contact-group__label">Магазин-салон и пункт самовывоза</div>
                <p>
                  Москва, Дорогобужская 14, корпус 1, подъезд 33,<br>
                  проходная Мосточлегмаш
                </p>
              </div>
              <div class="contact-group">
                <span class="orange mm">Пн – Вс,</span> с 10 – 19
              </div>
              <?php /* if( $work_hours = $model->getFields('work_hours') ) { ?>
                <div class="contact-group">
                  <?php foreach($work_hours as $item) { ?>
                    <?php echo $item->description?>
                    <?php echo $item->value?>
                  <?php } ?>
                </div>
              <?php } */ ?>
              <p>&nbsp;</p>
              <p>&nbsp;</p>
              <?php if( $phones = $model->getFields('phones') ) { ?>
                <div class="contact-group">
                  <?php foreach($phones as $phone) { ?>
                    <p><a href="tel:<?php echo $phone->getClearPhone(); ?>"><?php echo $phone->value?> <?php echo $phone->description?></a></p>
                  <?php } ?>
                </div>
              <?php } ?>
              <p>&nbsp;</p>
              <?php if( $emails = $model->getFields('emails') ) { ?>
                <div class="contact-group">
                  <?php foreach($emails as $email) { ?>
                    <p>
                      <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
                      <?php echo $email->description?>
                    </p>
                  <?php } ?>
                </div>
              <?php } ?>
              <div class="contact-page__panel-footer">
                <a class="contact-page__scheme-link js-overlay" href="#how-to-get-moscow-popup">Как добраться</a>
                <a class="contact-page__parking-link js-overlay" href="#parking-moscow-popup">Информация о парковке</a>
              </div>
              <div class="popup info-popup" id="how-to-get-moscow-popup">
                <button class="popup__close js-close-popup"></button>
                <div class="how-to-get-info">
                  <div class="item">
                    <div class="item__content">
                      <div class="item__caption">1. Проезд на&nbsp;общественном транспорте:</div>
                      <div class="item__text text-container">
                        <p>1) от&nbsp;ст.&nbsp;м. Кунцевская: маршрутка 556Н (ост.&nbsp;ул.Дорогобужская, 19), 575М (ост. з-д КИМ), автобусы 610, 612 (ост. з-д КИМ)</p>
                        <p>2) от&nbsp;платф. Рабочий посёлок: автобус 104, 779 (ост. з-д КИМ)</p>
                        <p>3) от&nbsp;ст.&nbsp;м. Юго-Западная: автобус 610 (ост. з-д КИМ)</p>
                        <p>4) от&nbsp;ст. Очаково: автобус 622 (ост. з-д КИМ)</p>
                        <p>5) от&nbsp;ст.&nbsp;м. Тёплый стан: автобус 781 (ост. з-д КИМ)</p>
                      </div>
                    </div>
                    <div class="item__image">
                      <a href="/f/scheme-1.jpg" data-fancybox>
                        <img src="/f/scheme-1.jpg" alt="">
                      </a>
                    </div>
                  </div>
                  <div class="item">
                    <div class="item__content">
                      <div class="item__caption">2. Магазин-салон и&nbsp;пункт самовывоза:</div>
                      <div class="item__text text-container">
                        <p class="h3">Одинцово, Маковского&nbsp;20. Магазин-салон и&nbsp;Пункт самовывоза</p>
                        <p>Мы&nbsp;работаем для клиентов Москвы, Московской области, а&nbsp;также любого города любого региона РФ. Быстро и&nbsp;качетсвенно доставим Ваш заказ в&nbsp;любую точку России.</p>
                        <p class="h3">Способы доставки до&nbsp;Вас:</p>
                        <p>1. По&nbsp;Москве и&nbsp;Московской области доставка осуществляется нашими курьерами.</p>
                        <p>2. В&nbsp;другие регионы&nbsp;РФ доставка осуществляется с&nbsp;помощью транспортных компаний, на&nbsp;Ваш выбор.</p>
                      </div>
                    </div>
                    <div class="item__image">
                      <a href="/f/scheme-2.jpg" data-fancybox>
                        <img src="/f/scheme-2.jpg" alt="">
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="popup info-popup" id="parking-moscow-popup">
                <button class="popup__close js-close-popup"></button>

              </div>
            </div>
            <div class="tabs-panel" id="odintsovo-tab">
              <div class="contact-group">
                <div class="contact-group__label">Магазин-салон и пункт самовывоза</div>
                <p>МО, Одинцово, Маковского 20</p>
              </div>
              <div class="contact-page__panel-footer">
                <a class="contact-page__scheme-link js-overlay" href="#how-to-get-odintsovo-popup">Как добраться</a>
                <a class="contact-page__parking-link js-overlay" href="#parking-odintsovo-popup">Информация о парковке</a>
              </div>
              <div class="popup info-popup" id="how-to-get-odintsovo-popup">
                <button class="popup__close js-close-popup"></button>

              </div>
              <div class="popup info-popup" id="parking-odintsovo-popup">
                <button class="popup__close js-close-popup"></button>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page__content">
    <div class="wrapper">
      <div class="contact-page__content-container">
        <?php if( $phones = $model->getFields('phones') ) { ?>
          <div class="contact-page__content-group">
            <div class="contact-page__content-label">Наши телефоны:</div>
            <?php foreach($phones as $phone) { ?>
              <p><a href="tel:<?php echo $phone->getClearPhone(); ?>"><?php echo $phone->value?> <?php echo $phone->description?></a></p>
            <?php } ?>
          </div>
        <?php } ?>
        <?php if( $emails = $model->getFields('emails') ) { ?>
          <div class="contact-page__content-group">
            <div class="contact-page__content-label">Наша электронная почта:</div>
            <?php foreach($emails as $email) { ?>
              <p>
                <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
                <?php echo $email->description?>
              </p>
            <?php } ?>
          </div>
        <?php } ?>
        <div class="contact-page__content-group">
          <div class="contact-page__content-label">По вопросам рекламы, продвижения:</div>
          <p>
            <a href="mailto:it@polov.ru">it@polov.ru</a>
          </p>
        </div>
      </div>
      <div class="contact-page__form">
        <div class="contact-page__form-caption">Поделитесь своим мнением о нашем магазине:</div>
        <form class="form one-column-form" action="/" method="post">
          <div class="form-row">
            <div class="form-label"><label>Имя*</label></div>
            <div class="form-field">
              <input class="inp" type="text">
            </div>
          </div>
          <div class="form-row">
            <div class="form-label"><label>Ваш отзыв</label></div>
            <div class="form-field">
              <textarea class="textarea" rows="3"></textarea>
            </div>
          </div>
          <div class="form-submit">
            <input class="submit-button" type="submit" value="Отправить">
          </div>
        </form>
      </div>
      <div class="contact-page__requisites">
        <div class="contact-page__requisites-caption">Наши реквизиты:</div>
        <div class="contact-page__requisites-text">
          <?php echo $model->notice?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('contact-critical.css')?>
