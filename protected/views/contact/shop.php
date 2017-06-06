<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="wrapper wide m40">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <h1 class="h1 light m20 contact--caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="contact long">
    <div class="contact--info">
      <div class="m20">

        <?php if( $phones = $model->getFields('phones') ) { ?>
          <div class="m10">
            <p class="bb m3">Телефон:</p>
            <?php foreach($phones as $phone) { ?>
              <p><?php echo $phone->value?> <?php echo $phone->description?></p>
            <?php } ?>
          </div>
        <?php } ?>

        <?php if( $address = $model->address ) { ?>
          <div class="m10">
            <p class="bb m3">Адрес:</p>
              <p><?php echo $address?></p>
          </div>
        <?php } ?>

        <?php if( $workTime = $model->work_time ) { ?>
          <div class="m10">
            <p class="bb m3">Режим работы:</p>
              <p><?php echo $workTime?></p>
          </div>
        <?php } ?>
      </div>
      <div class="text-container">
        <?php echo $model->notice;?>
      </div>

      <?php echo Yii::app()->cackle->reviews($model);?>
    </div>

    <div class="contact--map">
      <?php if( $mobileMap = $model->mobile_map ) {?>
        <div class="static-map">
          <?php echo $mobileMap;?>
        </div>
      <?php }?>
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

          var map = new YaMaps2('ymaps-map', <?php echo $model->getJsonMarker()?> , {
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

<?php //Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish("js/src/YaMaps2.js"), CClientScript::POS_END); ?>