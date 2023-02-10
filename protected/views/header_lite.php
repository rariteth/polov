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
          Профессиональный салон<br>напольных покрытий <br>с 2012г.
        </div>
      </div>
    </div>
  </div>

</header>
