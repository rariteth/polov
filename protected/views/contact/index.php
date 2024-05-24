<?php
/**
 * @var ContactController $this
 * @var Contact $model
 * @var Contact[] $items
 */
?>

<div class="contact-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="contact-page__caption subcaption"><?php echo Yii::app()->meta->setHeader('Контакты')?></h1>
  </div>

  <div class="contact-page__map">
    <div class="map" id="moscow-map">
      <div class="loader">
        <div class="part part--1"></div>
        <div class="part part--2"></div>
        <div class="part part--3"></div>
        <div class="part part--4"></div>
        <div class="part part--5"></div>
        <div class="part part--6"></div>
        <div class="part part--7"></div>
      </div>
    </div>
    <script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>
    <script>
      var IS_MOBILE = navigator.userAgent.match(/(iPad)|(iPhone)|(iPod)|(android)|(webOS)/i) !== null;
      ymaps.ready(function() {
        var map = new ymaps.Map('moscow-map', {
          center: [55.714346 - (IS_MOBILE ? 0 : 0.001), 37.418990 - (IS_MOBILE ? 0 : 0.003)],
          zoom: $(window).width() > 1024 ? 17 : 16,
          controls: ['zoomControl', 'typeSelector', 'geolocationControl', 'trafficControl', 'routeEditor']
        });

        map.behaviors.disable('scrollZoom');

        if (IS_MOBILE) {
          map.behaviors.disable('drag');
        }

        var markers = <?php echo json_encode($items)?>;
        var placemarks = [];

        $.each(markers, function(items) {
          var self = this;
           placemarks.push(new ymaps.Placemark(this.coordinates, {
                balloonContentBody: self.address
              }, {
                iconLayout: 'default#image',
                iconImageHref: '/i/map-mark.svg',
                iconImageSize: [81,101],
                iconImageOffset: [-80, 0],
                iconImageShape: null,
                hideIconOnBalloonOpen: false,
                // balloonPanelMaxMapArea: 'Infinity',
                // balloonPanelMaxHeightRatio: $(window).width() > 480 ? .85 : .5,
                shopId: 'shop-id-' + self.id
            }));
          });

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
            map.setCenter([placemark.geometry.getCoordinates()[0] * 1 - (IS_MOBILE ? 0 : 0.001), placemark.geometry.getCoordinates()[1] * 1 - (IS_MOBILE ? 0 : 0.003)]);
          });

          map.geoObjects.add(placemark);

          var polyline = new ymaps.Polyline([
            [55.712615, 37.420801], [55.713072, 37.420370], [55.712829, 37.419535], [55.713260, 37.419181], [55.713352, 37.419520], [55.713177, 37.419686],
          ], null, {
              strokeColor: '#f2874b',
              strokeWidth: $(window).width() > 480 ? 5 : 2
          });
          map.geoObjects.add(polyline);

        });
      });
    </script>

    <div class="wrapper">
      <div class="contact-page__panel">
        <div class="tabs contact-tabs tabs--default tabs--small js-tabs">
          <ul class="tabs-nav">
            <?php foreach($items as $item) {
              if($this->curcity['name'] == $item->name){?>
              <li><a class="js-show-on-map" data-id="shop-id-<?php echo $item->id;?>" href="#<?php echo $item->id;?>-tab"><?php echo $item->name?></a></li>
              <?php }?>
            <?php }?>
          </ul>

          <div class="tabs-content">
            <?php foreach($items as $item) {?>
              <div class="tabs-panel" id="<?php echo $item->id;?>-tab">
                <div class="contact-group">
                  <div class="contact-group__label">Магазин-салон и пункт самовывоза</div>
                    <?php echo $item->address;?>
                </div>
                <div class="contact-group">
                  <?php echo $item->work_time;?>
                </div>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <?php if( $phones = $model->getFields('phones') ) { ?>
                  <div class="contact-group">
                    <?php foreach($phones as $phone) { ?>
                      <p><a href="tel:<?php echo $phone->getClearPhone(); ?>" data-event="click" data-event-name="clicktel"><?php echo $phone->value?> <?php echo $phone->description?></a></p>
                    <?php } ?>
                  </div>
                <?php } ?>
                <p>&nbsp;</p>
                <?php if( $emails = $model->getFields('emails') ) { ?>
                  <div class="contact-group">
                    <?php foreach($emails as $email) { ?>
                      <p>
                        <?php echo $email->description?> <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>

                      </p>
                    <?php } ?>
                  </div>
                <?php } ?>
                <div class="contact-page__panel-footer">
                  <?php if( !empty($item->notice) ) {?>
                    <a class="contact-page__scheme-link js-overlay" href="#how-to-get-<?php echo $item->id;?>-popup">Как добраться</a>
                  <?php }?>
                  <?php if( !empty($item->parking) ) {?>
                    <a class="contact-page__parking-link js-overlay" href="#parking-<?php echo $item->id;?>-popup">Информация о парковке</a>
                  <?php }?>
                </div>
                <?php if( !empty($item->notice) ) {?>
                  <div class="popup info-popup" id="how-to-get-<?php echo $item->id;?>-popup">
                    <button class="popup__close js-close-popup"></button>
                    <div class="how-to-get-info">
                      <?php echo $item->notice;?>
                    </div>
                  </div>
                <?php }?>
                <?php if( !empty($item->parking) ) {?>
                  <div class="popup info-popup" id="parking-<?php echo $item->id;?>-popup">
                    <button class="popup__close js-close-popup"></button>
                    <?php echo $item->parking;?>
                  </div>
              <?php }?>
            </div>
            <?php }?>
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
              <p><a href="tel:<?php echo $phone->getClearPhone(); ?>" data-event="click" data-event-name="clicktel"><?php echo $phone->value?> <?php echo $phone->description?></a></p>
            <?php } ?>
          </div>
        <?php } ?>
        <?php if( $emails = $model->getFields('emails') ) { ?>
          <?php foreach($emails as $email) { ?>
          <div class="contact-page__content-group">
            <div class="contact-page__content-label"><?php echo $email->description?>:</div>
              <p>
                <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
              </p>
          </div>
          <?php } ?>
        <?php } ?>
      </div>

      <?php if(!empty($contactManager) && !empty($contactManager->content)){?>
        <div class="contact-page__requisites m20">
          <div class="contact-page__requisites-text">
           <?php  echo $contactManager->content; ?>
          </div>
        </div>
      <?php }?>

      <div class="contact-page__form">
        <div class="contact-page__form-caption">Поделитесь своим мнением о нашем магазине:</div>
        <?php echo $this->getContactForm()->render();?>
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

<?php if (!empty($this->curcity['id'])) { ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      $(function() {
        $('[data-id="shop-id-<?=$this->curcity['id']?>"]').click();

        setTimeout(() => {
          $('[data-id="shop-id-<?=$this->curcity['id']?>"]').click();
        }, 500);
      });
    });
  </script>
<?php } ?>
