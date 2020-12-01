<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="info-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Наши услуги')?>
    </h1>

    <div class="text-container">
      <p>
        В&nbsp;нашем салоне вы&nbsp;не&nbsp;просто покупаете отделочные материалы, но&nbsp;можете заказать актуальные услуги: доставка, укладка напольных покрытий и&nbsp;террасных систем, выезд менеджера с&nbsp;образцами декоров, а&nbsp;также воспользоваться услугами дизайнера и&nbsp;консультациями технологов.
      </p>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
    </div>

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

    <section class="feedback-section feedback-section--with-bg" id="service-order">
      <div class="subcaption">Заказать услугу</div>
      <form class="form one-column-form" action="/" method="post">
        <div class="form-row form-row--huge-margin">
          <div class="form-label form-label--big">
            <label>Выберите услугу</label>
          </div>
          <div class="form-field">
            <select class="js-services-list">
              <option value="1">Укладка напольных покрытий</option>
              <option value="2">Монтаж террасной доски, ступеней, ограждений из&nbsp;ДПК</option>
              <option value="3">Просчет материалов для обустройства террасы</option>
              <option value="4">Выезд менеджера с&nbsp;образцами</option>
              <option value="5">Услуги дизайнера</option>
              <option value="6">Доставка напольных покрытий</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-label">
            <label>Имя*</label>
          </div>
          <div class="form-field">
            <input class="inp" type="text">
          </div>
        </div>
        <div class="form-row">
          <div class="form-label">
            <label>Телефон*</label>
          </div>
          <div class="form-field">
            <input class="inp" type="tel">
          </div>
        </div>
        <div class="form-row">
          <div class="form-label">
            <label>E-mail*</label>
          </div>
          <div class="form-field">
            <input class="inp" type="email">
          </div>
        </div>
        <div class="form-submit">
          <input class="submit-button" type="submit" value="Оформить заказ">
        </div>
      </form>
    </section>

  </div>

</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
