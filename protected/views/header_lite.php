<?php
/**
 * @var FController $this
 */
?>

<header class="header header--lite">

  <div class="header__top">
    <div class="header__wrapper wrapper">
      <div class="header__logo-container">
        <a class="header__logo" <?php echo(Yii::app()->controller->route != 'index/index' ?'href="'.$this->createUrl('index/index').'"' : '' ) ?> rel="home">
          ПоловЪ
        </a>
        <div class="header__tagline">
          салон<br> напольных покрытий
        </div>
      </div>
    </div>
  </div>

</header>
