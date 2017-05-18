<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="wrapper wide m40">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <h1 class="h1 light m20 contact--caption"><?php echo Yii::app()->meta->setHeader('Контакты')?></h1>

  <div class="contact long">
    <div class="contact--info">
      <div class="m20">
        <div class="m10">
          <p class="bb m3">Телефон:</p>
          <p>+7 (495) 123-123-32</p>
        </div>
        <div class="m10">
          <p class="bb m3">Адрес:</p>
          <p>г. Москва, ул. Уличная 65, 30</p>
        </div>
        <div class="m10">
          <p class="bb m3">Режим работы:</p>
          <p>Ежедневно с 10:00 до 20:00</p>
        </div>
      </div>
      <div class="text-container">
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
        <p>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
          quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
          consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
          cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
      </div>
    </div>

    <div class="contact--map">
      <div class="static-map">
        <a href="https://yandex.ru/maps/?um=constructor%3Afe163c83a713757ab62369595beea3696b2e42eea056e75384ec4eab61cb04de&amp;source=constructorStatic" target="_blank"><img src="https://api-maps.yandex.ru/services/constructor/1.0/static/?um=constructor%3Afe163c83a713757ab62369595beea3696b2e42eea056e75384ec4eab61cb04de&amp;width=600&amp;height=400&amp;lang=ru_RU" alt="" style="border: 0;" /></a>
      </div>
      <div id="ymaps-map" class="map"></div>
      <script type="text/javascript" src="//api-maps.yandex.ru/2.1/?lang=ru_RU&load=package.standard%2Cpackage.clusters%2Cpackage.geoObjects&mode=release&onload=initYaMaps"></script>
      <script>
        function initYaMaps(){
          var icon = {
            layout: 'default#image',
            href: '/i/map-mark.png',
            size: [56, 72],
            offset: [-28, -72]
          };

          var map = new YaMaps2('ymaps-map', [{"id":"2","dealer_id":"2","city_id":"city-1","href":"\/shop\/moscow_donskoi\/","url":"\u041b\u0435\u043d\u0438\u043d\u0441\u043a\u0438\u0439 \u043f\u0440\u043e\u0441\u043f\u0435\u043a\u0442","email":{},"city":"\u041c\u043e\u0441\u043a\u0432\u0430","address":"<p class=\"address-icon\"><p>\u0433. \u041c\u043e\u0441\u043a\u0432\u0430<br>5-\u0439 \u0414\u043e\u043d\u0441\u043a\u043e\u0439 \u043f\u0440-\u0434, \u0434. 4<\/p>\r\n<\/p>","worktime":"<p>\u0412\u0440\u0435\u043c\u044f \u0440\u0430\u0431\u043e\u0442\u044b<br>\u0441 10:00 \u0434\u043e 22:00 \u0435\u0436\u0435\u0434\u043d\u0435\u0432\u043d\u043e<\/p>","coordinates":["55.707339","37.597243"],"phone":"<p class=\"phone-icon\">8 (800) 100-05-03<\/p><p class=\"phone-icon\">+7 (495) 926-98-37 (\u0434\u043e\u0431. 337)<\/p>","dealer":{"name":"\u041b\u0435\u043d\u0438\u043d\u0441\u043a\u0438\u0439 \u043f\u0440\u043e\u0441\u043f\u0435\u043a\u0442","img":""},"position":"","city_position":""},{"id":"5","dealer_id":"5","city_id":"city-1","href":"\/shop\/moscow_brat\/","url":"\u0411\u0440\u0430\u0442\u0438\u0441\u043b\u0430\u0432\u0441\u043a\u0430\u044f","email":{},"city":"\u041c\u043e\u0441\u043a\u0432\u0430","address":"<p class=\"address-icon\"><p>\u0433. \u041c\u043e\u0441\u043a\u0432\u0430<br> \u0443\u043b. \u0411\u0440\u0430\u0442\u0438\u0441\u043b\u0430\u0432\u0441\u043a\u0430\u044f \u0434. 13, \u043a.1<\/p>\r\n<\/p>","worktime":"<p>\u0412\u0440\u0435\u043c\u044f \u0440\u0430\u0431\u043e\u0442\u044b<br>\u0427\u0442-\u0412\u0441: 11:00 \u0434\u043e 20:00<\/p>","coordinates":["55.661013","37.760369"],"phone":"<p class=\"phone-icon\">8 800 100-05-03 (\u0434\u043e\u0431. 338)<\/p><p class=\"phone-icon\">+7 (495) 151-18-14<\/p>","dealer":{"name":"\u0411\u0440\u0430\u0442\u0438\u0441\u043b\u0430\u0432\u0441\u043a\u0430\u044f","img":""},"position":"","city_position":""},{"id":"3","dealer_id":"3","city_id":"city-2","href":"\/shop\/voronezh_plexanovskaya\/","url":"\u041f\u043b\u0435\u0445\u0430\u043d\u043e\u0432\u0441\u043a\u0430\u044f","email":{},"city":"\u0412\u043e\u0440\u043e\u043d\u0435\u0436","address":"<p class=\"address-icon\">\u0433. \u0412\u043e\u0440\u043e\u043d\u0435\u0436<br> \u0443\u043b. \u041f\u043b\u0435\u0445\u0430\u043d\u043e\u0432\u0441\u043a\u0430\u044f, \u0434. 52\r\n<\/p>","worktime":"\u041f\u043d-\u0421\u0431: \u0441 10:00 \u0434\u043e 20:00<br \/>\r\n\u0412\u0441\u043a: \u0441 10:00 \u0434\u043e 19:00\r\n\r\n","coordinates":["51.671579","39.188914"],"phone":"<p class=\"phone-icon\">+7(473)276-99-02<\/p>","dealer":{"name":"\u041f\u043b\u0435\u0445\u0430\u043d\u043e\u0432\u0441\u043a\u0430\u044f","img":""},"position":"","city_position":""},{"id":"4","dealer_id":"4","city_id":"city-3","href":"\/shop\/tula_lenina\/","url":"\u041f\u0440\u043e\u0441\u043f\u0435\u043a\u0442 \u041b\u0435\u043d\u0438\u043d\u0430 \"\u041b\u0438\u043a\u0435\u0440\u043a\u0430 \u041b\u043e\u0444\u0442\"","email":{},"city":"\u0422\u0443\u043b\u0430","address":"<p class=\"address-icon\"><p>\u0433. \u0422\u0443\u043b\u0430, \u041f\u0440\u043e\u0441\u043f\u0435\u043a\u0442 \u041b\u0435\u043d\u0438\u043d\u0430, 85, \u043a\u043e\u0440\u043f\u0443\u0441 \"\u0420\",<br \/>\u0431\u0443\u0442\u0438\u043a 1-3 (\u0422\u0420\u0426 \"\u041b\u0438\u043a\u0435\u0440\u043a\u0430 \u041b\u043e\u0444\u0442\")<\/p><\/p>","worktime":"<p>\r\n\u041f\u043d-\u041f\u0442: \u0441 10:00 \u0434\u043e 21:00<br \/>\r\n\u0421\u0431-\u0412\u0441: \u0441 11:00 \u0434\u043e 21:00<\/p>","coordinates":["54.1753161","37.5984872"],"phone":"<p class=\"phone-icon\">+7 (4872) 71-62-55<\/p><p class=\"phone-icon\">8 (800) 775-06-53<\/p>","dealer":{"name":"\u041f\u0440\u043e\u0441\u043f\u0435\u043a\u0442 \u041b\u0435\u043d\u0438\u043d\u0430 \"\u041b\u0438\u043a\u0435\u0440\u043a\u0430 \u041b\u043e\u0444\u0442\"","img":""},"position":"","city_position":""}], {
            placemark: {
              balloonMaxWidth: 280,
              iconLayout: icon.layout,
              iconImageHref: icon.href,
              iconImageSize: icon.size,
              iconImageOffset: icon.offset
            },

            clusterer: {
              gridSize : 72,
              clusterBalloonMaxWidth: 280,
              clusterBalloonMaxHeight: 400,
              clusterIconContentLayout: null,
              clusterIcons: [{
                href: icon.href,
                size: icon.size,
                offset: icon.offset
              }]
            }
          });

          if (IS_TOUCH_DEVICE) {
            map.behaviors.disable(['drag']);
          }
        }
      </script>
    </div>
  </div>
</div>

<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish("js/src/YaMaps2.js"), CClientScript::POS_END); ?>