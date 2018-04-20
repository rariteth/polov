<?php
/**
 * @var FController $this
 */
?>

<a class="header--city js-header-city" style="cursor: pointer"><?php echo Yii::app()->location->getCurrentLocation()->getCity();?></a>

<?php if( !Yii::app()->location->isSafeMode() && !Yii::app()->location->isConfirmed() ) {?>
  <div class="city-confirm-popup" id="city-confirm-popup">
    <div class="city-confirm-popup--text">
      Информация о доставке<br>
      будет отображаться для региона
    </div>
    <div class="city-confirm-popup--city">
      г. <?php echo Yii::app()->location->getCurrentLocation()->getCity();?>
    </div>
    <div class="city-confirm-popup--controls">
      <button class="city-confirm-popup--accept-button js-save-city">Все верно</button>
      <button class="city-confirm-popup--change-button js-change-city">Выбрать другой</button>
    </div>
  </div>
<?php }?>

<div class="popup city-popup" id="city-popup">
  <button class="popup--close js-close-popup"></button>
  <?php if( Yii::app()->location->isSafeMode()  ) {?>
    <div class="city-popup--cities-list">Сервис определения городов временно не доступен.</div>
  <?php } else {?>
    <div class="city-popup--caption">Укажите ваш город</div>
    <form class="city-popup--form js-city-form" action="<?php echo Yii::app()->createUrl('location/setByAddress')?>" method="post">
      <input name="address" id="address" class="inp" type="text" placeholder="Доставляем по всей России, начните набирать свой город" />
      <input class="btn" type="submit" value="Применить" />
    </form>
    <?php Yii::app()->clientScript->registerCssFile('https://cdn.jsdelivr.net/npm/suggestions-jquery@17.10.0/dist/css/suggestions.min.css');?>
    <?php Yii::app()->clientScript->registerScriptFile('https://cdn.jsdelivr.net/npm/suggestions-jquery@17.10.0/dist/js/jquery.suggestions.min.js');?>
    <script type="text/javascript">

      document.addEventListener('DOMContentLoaded', function() {

        $("#address").suggestions({
          token: "<?php echo (new \argilla\ext\dadata\DaDataConfig())->getToken()?>",
          type: "ADDRESS",
          bounds: "city",
          constraints: {
            label: "",
            locations: {
              city_type_full: "город",
              country: 'россия'
            }
          },
          /* Вызывается, когда пользователь выбирает одну из подсказок */
          onSelect: function(suggestion) {
            // $('.js-city-form').submit();
          }
        });

      });
    </script>

    <div class="city-popup--cities-list js-cities-list">
      <?php foreach(Yii::app()->location->getPopularCityList() as $item) {?>
        <div class="item js-apply-city"><?php echo $item->getCity();?></div>
      <?php }?>
    </div>
  <?php }?>
</div>
