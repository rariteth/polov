<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="info-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Наши услуги')?>
    </h1>

    <?php echo $model->content?>


    <div class="services-list">
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-1.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Укладка напольных покрытий</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="1" href="#service-order">Заказать</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-4.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Монтаж террасной доски, ступеней, ограждений из&nbsp;ДПК</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="2" href="#service-order">Заказать</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-5.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Просчет материалов для обустройства террасы</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="3" href="#service-order">Заказать</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-2.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Выезд менеджера с&nbsp;образцами</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="4" href="#service-order">Заказать</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-3.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Услуги дизайнера</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="5" href="#service-order">Заказать</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-6.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Доставка напольных покрытий</div>
          <a class="item__more-button js-scroll-to js-select-service" data-service="6" href="#service-order">Заказать</a>
        </div>
      </div>
    </div>

    <p>&nbsp;</p>
    <p>&nbsp;</p>

    <?php $this->renderPartial('_form_services', $_data_);?>

  </div>

</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
