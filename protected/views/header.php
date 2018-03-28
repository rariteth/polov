<?php
/**
 * @var FController $this
 */
?>

<header class="header row row_equal-heights">
  <button class="header--mobile-menu-trigger js-toggle-mobile-menu"><div class="bars"></div></button>

  <div class="column column_2 header--logo-column">
    <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Про Уют
    </a>
    <div class="header--slogan">профессиональный подход<br> к созданию уюта</div>
  </div>
  <div class="column column_8 column_xl-10">
    <div class="header--line header--line_1">
      <a href="#callback-popup" class="header--callback-link js-overlay">Обратный<br> звонок</a>

      <?php if( ViewHelper::contact() ) {?>
        <div class="header--phones">
          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div class="item">
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            </div>
          <?php }?>
        </div>

        <div class="header--worktime">
          <?php if( $workTime = ViewHelper::contact()->notice ) {?>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      <?php }?>

      <a class="header--link" href="<?php echo $this->createUrl('info/index', ['url' => 'payment_and_delivery'])?>">Доставка и оплата</a>

      <div class="header--link-with-dropdown">
        <a class="header--link">Покупателям</a>
          <ul class="dropdown">
            <?php foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
              <li><a href="<?php echo $item->getUrl()?>" title=""><?php echo $item->getLabel()?></a></li>
            <?php } ?>
          </ul>
      </div>


      <a class="header--city js-header-city" style="cursor: pointer"><?php echo Yii::app()->location->getCurrentLocation()->getCity();?></a>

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

      <div class="popup city-popup" id="city-popup">
        <button class="popup--close js-close-popup"></button>
        <div class="city-popup--caption">Укажите ваш город</div>
        <form class="city-popup--form js-city-form" action="<?php echo Yii::app()->createUrl('location/setByAddress')?>" method="post">
          <input name="address" id="address" class="inp" type="text" placeholder="Доставляем по всей России, начните набирать свой город" />
          <input class="btn" type="submit" value="Сохранить" />
        </form>
        <?php Yii::app()->clientScript->registerCssFile('https://cdn.jsdelivr.net/npm/suggestions-jquery@17.10.0/dist/css/suggestions.min.css');?>
        <?php Yii::app()->clientScript->registerScriptFile('https://cdn.jsdelivr.net/npm/suggestions-jquery@17.10.0/dist/js/jquery.suggestions.min.js');?>
        <script type="text/javascript">

          document.addEventListener('DOMContentLoaded', function() {

              $("#address").suggestions({
                token: "f4dbb0ed5d42b725e3d38c0921067486c6ae7d5f",
                type: "ADDRESS",
                bounds: "city",
                /* Вызывается, когда пользователь выбирает одну из подсказок */
                onSelect: function(suggestion) {
                  console.log(suggestion);
                  $('.js-city-form').submit();
                }
            });

          });
        </script>

        <div class="city-popup--cities-list js-cities-list">
          <?php foreach(Yii::app()->location->getPopularCityList() as $item) {?>
            <div class="item js-apply-city"><?php echo $item->getCity();?></div>
          <?php }?>
        </div>
      </div>
    </div>

    <?php $this->renderPartial('/_menu', $_data_);?>

    <div class="header--line header--line_3">
      <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header--search">
        <?php
          $this->widget('SearchWidget', array(
            'value' => $this->id === 'search' && isset($this->query) ? $this->query : '',
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'поиск по каталогу / у нас более 20 000 тысяч товаров',
            )
          ));
        ?>
        <input class="btn" type="submit" value="Найти">
      </form>

      <?php /*
      <a class="header--favorites" href="">Избранное</a>
      */ ?>

      <?php /*
      <a class="header--favorites is-filled" href=""><span class="header--favorites-counter">10</span>Избранное</a>
      */ ?>

      <?php $this->renderPartial('/_basket_header');?>
    </div>
  </div>
</header>

<?php $this->renderPartial('/_mobile-menu');?>