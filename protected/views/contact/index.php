<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<script src="http://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>

<div class="contact-wrap">
  <div class="wrapper level-1-paddings">
    <div class="h1 uppercase normal-m"><?php echo $model->name?></div>
  </div>

  <div class="contact-tabs tabs js-tabs">
    <div class="wrapper level-1-paddings">
      <ul class="tabs-nav">
        <li class="active"><a href="#moscow-tab-0"><span>Карта</span></a></li>
        <li><a href="#moscow-tab-1"><span>Пешком</span></a></li>
        <li><a href="#moscow-tab-2"><span>На машине</span></a></li>
        <li><a href="#moscow-tab-3"><span>Фото салона</span></a></li>
      </ul>
    </div>

    <div class="contact-tabs-content">
      <div class="tabs-panel" id="moscow-tab-0">
        <div class="contact--map">
          <?php echo $model->map?>

          <div class="contacts--panel-wrapper">
            <div class="wrapper">
              <div class="contacts--panel">
                <div class="group">
                  <span class="bb">Адрес:</span>
                  <span class="inline-paragraph">
                    <?php echo $model->address?>
                  </span>
                </div>

                <?php if( $url = $model->url ) { ?>
                  <div class="group">
                    <span class="bb">URL-адрес:</span>
                    <a href="<?php echo $url?>"><?php echo $url?></a>
                  </div>
                <?php } ?>

                <?php if( $phones = $model->getFields('phones') ) { ?>
                  <div class="group">
                    <div class="half-m bb">Телефоны:</div>
                    <?php foreach($phones as $phone) { ?>
                      <p class="s18 bb phone-item">
                        <a href="tel:<?php echo $phone->value?>"><?php echo $phone->value?></a>
                        <span class="s12 nn"><?php echo $phone->description?></span>
                      </p>
                    <?php } ?>
                  </div>
                <?php } ?>

                <div class="group">
                  <div class="s13">
                    <p>Время работы: с 10:00 до 23:00 ежедневно</p>
                    <p>Прием заказов по телефону: с 9:00 до 22:00 ежедневно</p>
                  </div>
                </div>

                <?php if( $emails = $model->getFields('emails') ) { ?>
                  <div class="group">
                    <?php foreach($emails as $email) { ?>
                      <span class="bb">e-mail:</span>
                      <span class="inline-paragraph">
                        <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
                      </span>
                    <?php } ?>
                  </div>
                <?php } ?>

                <div class="group">
                  <span class="bb">Координаты GPS:</span>
                  <span class="inline-paragraph">55.7072, 37.5979</span>
                </div>

                <?php if ( empty($model->notice) ) { ?>
                  <div class="contacts--panel-notice">
                    <?php echo $model->notice?>

                    <table class="qr-table">
                      <tr>
                        <td>
                          <div class="half-m">
                            <img src="/f/images/qr.png" alt="" />
                          </div>
                          <div class="gray s14 nowrap">QR-код с адресом и телефоном</div>
                        </td>
                        <td class="s13">
                          <p>- 10 минут пешком от метро Ленинский проспект</p>
                          <p>- 2 минуты от Третьего транспортного кольца</p>
                          <p>- крупнейший велосалон в Москве, 600 кв. метров</p>
                          <p>- 500 моделей велосипедов в наличии</p>
                          <p>- продажа в кредит, оплата картами, доставка по Москве</p>
                          <p>- веломастерская</p>
                        </td>
                      </tr>
                    </table>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="tabs-panel" id="moscow-tab-1">
        <div class="contact--map">
          <div id="moscow-route" class="map scheme"></div>
          <script>
            ymaps.ready(function () {
              var moscowMap = new ymaps.Map('moscow-route', {
                center: [55.707339, 37.590243],
                zoom: 16,
                controls: ['zoomControl', 'typeSelector', 'geolocationControl', 'trafficControl', 'routeEditor']
              });

              moscowMap.behaviors.disable('scrollZoom');

              if ( window.IS_MOBILE ) {
                moscowMap.behaviors.disable('drag');
              }

              var placemarks = [
                new ymaps.Placemark([55.707339, 37.597243], {}, {
                  iconLayout: 'default#image',
                  iconImageHref: '/i/map-mark.png',
                  iconImageSize   : [80, 94],
                  iconImageOffset : [-13, -94],
                  iconImageShape: null
                })
              ];

              $.map(placemarks, function(index) {
                moscowMap.geoObjects.add(index);
              });

              var route = new ymaps.Polyline([
                [55.708347, 37.587397],
                [55.708153, 37.58729],
                [55.70633, 37.591485],
                [55.705088, 37.595819],
                [55.707014, 37.597686]
              ], {}, {
                strokeColor: "#129dde",
                strokeWidth: 4,
                strokeOpacity: 1
              });

              moscowMap.geoObjects.add(route);
            });
          </script>

          <div class="contacts--panel-wrapper">
            <div class="wrapper">
              <div class="contacts--panel">
                <div class="text-container">
                  <p class="bb">
                    Как пройти пешком от метро «Ленинский проспект»
                  </p>
                  <p>
                    Время в пути – 8-10 минут. Выходим из метро «Ленинский проспект», последний вагон из центра. Идем в сторону торгово-развлекательного центра «Гагаринский». Переходим улицу Вавилова и идем 500 м вдоль Третьего транспортного кольца до 5-го Донского проезда. Поворачиваем налево и идем 270 м до дома 11, строение 2.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="tabs-panel" id="moscow-tab-2">
        <div class="contact--map">
          <div id="moscow-auto-route" class="map scheme"></div>
          <script>
            ymaps.ready(function () {
              var moscowMap = new ymaps.Map('moscow-auto-route', {
                center: [55.706339, 37.598243],
                zoom: 16,
                controls: ['zoomControl', 'typeSelector', 'geolocationControl', 'trafficControl', 'routeEditor']
              });

              moscowMap.behaviors.disable('scrollZoom');

              if ( window.IS_MOBILE ) {
                moscowMap.behaviors.disable('drag');
              }

              var placemarks = [
                new ymaps.Placemark([55.707339, 37.597243], {}, {
                  iconLayout: 'default#image',
                  iconImageHref: '/i/map-mark.png',
                  iconImageSize   : [80, 94],
                  iconImageOffset : [-13, -94],
                  iconImageShape: null
                })
              ];

              $.map(placemarks, function(index) {
                moscowMap.geoObjects.add(index);
              });

              var route = new ymaps.Polyline([
                [55.703282, 37.601355],
                [55.703628, 37.600014],
                [55.704124, 37.598534],
                [55.704924, 37.595873],
                [55.707087, 37.598019]
              ], {}, {
                strokeColor: "#129dde",
                strokeWidth: 4,
                strokeOpacity: 1
              });

              moscowMap.geoObjects.add(route);
            });
          </script>

          <div class="contacts--panel-wrapper">
            <div class="wrapper">
              <div class="contacts--panel">
                <div class="text-container">
                  <p class="bb">
                    Как проехать на машине с внутренней стороны Третьего транспортного кольца:
                  </p>
                  <p>
                    Съехать с Третьего транспортного кольца направо на дублер по указателю на 5-ый Донской проезд. На повороте свернуть направо в 5-ый Донской проезд. Проехать 270 метров вперед, слева будет 5-этажное здание, вход в магазин в правом крыле.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="tabs-panel" id="moscow-tab-3">
        <div class="contact--gallery js-gallery">
          <a href="/f/images/shop-1.jpg" class="gallery-item half-height half-width js-gallery-item"
              style="background-image: url(/f/images/shop-1.jpg)">
            <img src="/f/images/shop-1.jpg" alt="" />
          </a>

          <a href="/f/images/shop-2.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-2.jpg)">
            <img src="/f/images/shop-2.jpg" alt="" />
          </a>

          <a href="/f/images/shop-3.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-3.jpg)">
            <img src="/f/images/shop-3.jpg" alt="" />
          </a>

          <a href="/f/images/shop-4.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-4.jpg)">
            <img src="/f/images/shop-4.jpg" alt="" />
          </a>

          <a href="/f/images/shop-5.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-5.jpg)">
            <img src="/f/images/shop-5.jpg" alt="" />
          </a>

          <a href="/f/images/shop-6.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-6.jpg)">
            <img src="/f/images/shop-6.jpg" alt="" />
          </a>

          <a href="/f/images/shop-7.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-7.jpg)">
            <img src="/f/images/shop-7.jpg" alt="" />
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="contact-wrap">
  <div class="wrapper level-1-paddings">
    <div class="h1 uppercase normal-m">Воронеж</div>
  </div>

  <div class="contact-tabs tabs js-tabs">
    <div class="wrapper level-1-paddings">
      <ul class="tabs-nav">
        <li class="active"><a href="#voronezh-tab-0"><span>Карта</span></a></li>
        <li><a href="#voronezh-tab-1"><span>Фото салона</span></a></li>
      </ul>
    </div>

    <div class="contact-tabs-content">
      <div class="tabs-panel" id="voronezh-tab-0">
        <div class="contact--map">
          <div id="voronezh-map" class="map"></div>
          <script>
            ymaps.ready(function () {
              var voronezhMap = new ymaps.Map('voronezh-map', {
                center: [55.707339, 37.590243],
                zoom: 16,
                controls: ['zoomControl', 'typeSelector', 'geolocationControl', 'trafficControl', 'routeEditor']
              });

              voronezhMap.behaviors.disable('scrollZoom');

              if ( window.IS_MOBILE ) {
                voronezhMap.behaviors.disable('drag');
              }

              var placemarks = [
                new ymaps.Placemark([55.707339, 37.597243], {}, {
                  iconLayout: 'default#image',
                  iconImageHref: '/i/map-mark.png',
                  iconImageSize   : [80, 94],
                  iconImageOffset : [-13, -94],
                  iconImageShape: null
                })
              ];

              $.map(placemarks, function(index) {
                voronezhMap.geoObjects.add(index);
              });
            });
          </script>

          <div class="contacts--panel-wrapper">
            <div class="wrapper">
              <div class="contacts--panel">
                <div class="group">
                  <span class="bb">Адрес:</span>
                  <span class="inline-paragraph">
                    <?php echo $model->address?>
                  </span>
                </div>

                <?php if( $url = $model->url ) { ?>
                  <div class="group">
                    <span class="bb">URL-адрес:</span>
                    <a href="<?php echo $url?>"><?php echo $url?></a>
                  </div>
                <?php } ?>

                <?php if( $phones = $model->getFields('phones') ) { ?>
                  <div class="group">
                    <div class="half-m bb">Телефоны:</div>
                    <?php foreach($phones as $phone) { ?>
                      <p class="s18 bb phone-item">
                        <a href="tel:<?php echo $phone->value?>"><?php echo $phone->value?></a>
                        <span class="s12 nn"><?php echo $phone->description?></span>
                      </p>
                    <?php } ?>
                  </div>
                <?php } ?>

                <div class="group">
                  <div class="s13">
                    <p>Время работы: с 10:00 до 23:00 ежедневно</p>
                    <p>Прием заказов по телефону: с 9:00 до 22:00 ежедневно</p>
                  </div>
                </div>

                <?php if( $emails = $model->getFields('emails') ) { ?>
                  <div class="group">
                    <?php foreach($emails as $email) { ?>
                      <span class="bb">e-mail:</span>
                      <span class="inline-paragraph">
                        <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
                      </span>
                    <?php } ?>
                  </div>
                <?php } ?>

                <div class="group">
                  <span class="bb">Координаты GPS:</span>
                  <span class="inline-paragraph">55.7072, 37.5979</span>
                </div>

                <?php if ( empty($model->notice) ) { ?>
                  <div class="contacts--panel-notice">
                    <?php echo $model->notice?>

                    <table class="qr-table">
                      <tr>
                        <td>
                          <div class="half-m">
                            <img src="/f/images/qr.png" alt="" />
                          </div>
                          <div class="gray s14 nowrap">QR-код с адресом и телефоном</div>
                        </td>
                        <td class="s13">
                          <p>- 10 минут пешком от метро Ленинский проспект</p>
                          <p>- 2 минуты от Третьего транспортного кольца</p>
                          <p>- крупнейший велосалон в Москве, 600 кв. метров</p>
                          <p>- 500 моделей велосипедов в наличии</p>
                          <p>- продажа в кредит, оплата картами, доставка по Москве</p>
                          <p>- веломастерская</p>
                        </td>
                      </tr>
                    </table>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="tabs-panel" id="voronezh-tab-1">
        <div class="contact--gallery js-gallery">
          <a href="/f/images/shop-1.jpg" class="gallery-item half-height half-width js-gallery-item"
              style="background-image: url(/f/images/shop-1.jpg)">
            <img src="/f/images/shop-1.jpg" alt="" />
          </a>

          <a href="/f/images/shop-2.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-2.jpg)">
            <img src="/f/images/shop-2.jpg" alt="" />
          </a>

          <a href="/f/images/shop-3.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-3.jpg)">
            <img src="/f/images/shop-3.jpg" alt="" />
          </a>

          <a href="/f/images/shop-4.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-4.jpg)">
            <img src="/f/images/shop-4.jpg" alt="" />
          </a>

          <a href="/f/images/shop-5.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-5.jpg)">
            <img src="/f/images/shop-5.jpg" alt="" />
          </a>

          <a href="/f/images/shop-6.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-6.jpg)">
            <img src="/f/images/shop-6.jpg" alt="" />
          </a>

          <a href="/f/images/shop-7.jpg" class="gallery-item half-height quarter-width js-gallery-item"
              style="background-image: url(/f/images/shop-7.jpg)">
            <img src="/f/images/shop-7.jpg" alt="" />
          </a>
        </div>
      </div>
    </div>
  </div>
</div>