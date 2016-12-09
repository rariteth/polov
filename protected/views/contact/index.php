<?php
/**
 * @var ContactController $this
 * @var Contact[] $models
 */
?>

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper level-1-paddings categories-list normal-m not-mobile">
  <?php foreach($models as $i => $model) { ?>
    <a href="#city-<?php echo $i?>" class="js-scroll-to" data-offset="-10"><?php echo $model->name?></a>
  <?php } ?>
</div>

<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>

<?php foreach($models as $i => $model) { ?>
<div class="contact-wrap" id="city-<?php echo $i?>">
  <div class="wrapper level-1-paddings">
    <div class="h1 bb normal-m"><?php echo $model->name?></div>
  </div>

  <div class="contact-tabs tabs js-tabs">
    <div class="wrapper level-1-paddings">
      <ul class="tabs-nav">
        <li class="active"><a href="#contact-<?php echo $i?>-tab-0"><span>Карта</span></a></li>
        <?php if( $i == 0 ) { ?>
        <li><a href="#contact-<?php echo $i?>-tab-1"><span>Пешком</span></a></li>
        <li><a href="#contact-<?php echo $i?>-tab-2"><span>На машине</span></a></li>
        <?php } ?>
        <?php if( !empty($model->getImages()) ) { ?>
        <li><a href="#contact-<?php echo $i?>-tab-3"><span>Фото салона</span></a></li>
        <?php } ?>
      </ul>
    </div>

    <div class="contact-tabs-content">
      <div class="tabs-panel" id="contact-<?php echo $i?>-tab-0">
        <div class="contact--map">
          <div class="only-mobile line-height-zero">
            <?php if( $i == 0 ) { ?>
              <a href="/i/moscow-map.jpg" class="js-zoom"><img src="/i/moscow-map.jpg"></a>
            <?php } else { ?>
              <a href="/f/contact/<?php echo $model->img_big; ?>" class="js-zoom"><img src="/f/contact/<?php echo $model->img_big; ?>"></a>
            <?php } ?>
          </div>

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

                <?php echo $model->notice?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php if( $i == 0 ) { ?>
      <div class="tabs-panel" id="contact-<?php echo $i?>-tab-1">
        <div class="contact--map">
          <div class="only-mobile line-height-zero">
            <a href="/i/moscow-map-2.jpg" class="js-zoom"><img src="/i/moscow-map-2.jpg"></a>
          </div>

          <div id="contact-<?php echo $i?>-route" class="map scheme not-mobile"></div>
          <script>
            ymaps.ready(function () {
              var moscowMap = new ymaps.Map('contact-<?php echo $i?>-route', {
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

      <div class="tabs-panel" id="contact-<?php echo $i?>-tab-2">
        <div class="contact--map">
          <div class="only-mobile line-height-zero">
            <a href="/i/moscow-map-3.jpg" class="js-zoom"><img src="/i/moscow-map-3.jpg"></a>
          </div>

          <div id="contact-<?php echo $i?>-auto-route" class="map scheme not-mobile"></div>
          <script>
            ymaps.ready(function () {
              var moscowMap = new ymaps.Map('contact-<?php echo $i?>-auto-route', {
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
      <?php } ?>

      <div class="tabs-panel" id="contact-<?php echo $i?>-tab-3">
        <div class="contact--gallery js-gallery">
          <?php foreach($model->getImages() as $i => $image) { ?>
          <a href="<?php echo $image?>" class="gallery-item half-height <?php echo $i == 0 ? 'half-width' : 'quarter-width'?> js-gallery-item" style="background-image: url('<?php echo $image?>')">
            <img src="<?php echo $image?>" alt="" />
          </a>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php } ?>