<?php
/**
 * @var ContactController $this
 * @var Contact $contact
 */
?>

<div class="wrapper wide m40">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <h1 class="h1 light m20 contact--caption"><?php echo Yii::app()->meta->setHeader('Контакты')?></h1>

  <div class="contact m35">
    <div class="contact--info">
        <div class="contact--phone">
          <div class="contact--group-value">
            <?php foreach($contact->getFields('phones') as $phone) {?>
              <a href="tel:<?php echo $phone->getClearPhone();?>" class="phone-1">
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            <?php }?>
          </div>

          <?php if( $callbackBlock = $contact->getBlockBySysname('callback') ) echo $callbackBlock;?>
        </div>

        <?php if( $workTime = $contact->getBlockBySysname('work_time') ) {?>
          <div class="contact--worktime">
            <div class="contact--group-value">
              <?php echo $workTime;?>
            </div>

            <?php if( $shopsBlock = $contact->getBlockBySysname('shops') ) echo $shopsBlock;?>
          </div>
        <?php }?>

      <?php if( $emails = $contact->getFields('emails') ) {?>
        e-mail:
        <?php foreach($contact->getFields('emails') as $email) {?>
          <a href="mailto:<?php echo $email->value;?>">
            <?php echo $email->value.' '.$email->description;?>
          </a>
        <?php }?>
      <?php }?>
      <?php echo $contact->notice;?>
    </div>

    <div class="contact--map">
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

          var map = new YaMaps2('ymaps-map', <?php echo $contact->getJsonMarkers()?>, {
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

  <?php if( $shopsBlock = $contact->getBlockBySysname('info') ) echo $shopsBlock;?>
</div>

<?php if( $shops = $contact->getChildren() ) {?>

  <div class="wrapper wide">
    <div class="h1 light m20 contact--caption">Наши магазины</div>
  </div>

  <div class="contact--shops-section">
    <div class="wrapper wide">
      <div class="contact--shops-list">
        <?php foreach($shops as $shop) { ?>
          <?php $this->renderPartial('_shop', ['data' => $shop]);?>
        <?php } ?>
      </div>

      <?php if( $propertiesBlock = $contact->getBlockBySysname('properties') ) {?>
        <div class="h1 light m20"><?php echo $propertiesBlock->name;?></div>
        <div class="text-container s13 m50">
          <?php echo $propertiesBlock->content;?>
        </div>
      <?php }?>
    </div>
  </div>

<?php }?>

<div class="wrapper wide">
  <?php echo Yii::app()->cackle->reviews($contact);?>
</div>

<?php //Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish("js/src/YaMaps2.js"), CClientScript::POS_END); ?>