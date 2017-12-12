<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>
<div class="wrapper nofloat">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="howtoby--header">
  <div class="blog-wrapper">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
    <div class="howtoby-header--text">
      <p>
        Просто отправьте нам заявку любым удобным способом:<br>
        через корзину или по телефону.
      </p>
      <p>
        Оплата при получении.
      </p>
    </div>
  </div>
</div>

<div class="blog-wrapper text-container info-text-container">
  <div class="info--caption">Статус товара</div>

  <div class="group m80" style="line-height: 1.5">
    <div class="l-main">
      <div class="h2 uppercase bb">Быстрая покупка</div>
      <p>
        Напитки со статусом “быстрая покупка” мы привезем в день размещения заявки:
      </p>
      <ul>
        <li>если заявка сделана до 13-00, доставка будет выполнена до 15-00 текущего дня</li>
        <li>если заявка сделана до 18-00, то доставка будет выполнена до 21-00 текущего дня</li>
        <li>если заявка сделана после 18-00, то доставка будет выполнена до 15-00 следующего рабочего дня</li>
      </ul>
      <p>
        Либо мы забронируем товар на удобное для Вас время.
      </p>
    </div>

    <div class="r-main">
      <div class="h2 uppercase bb">В наличии</div>
      <p>
        Остальные напитки со статусом в наличии будут доступны для Вас через день после размещения заявки.
      </p>

      <div class="h2 uppercase bb">Нет в наличии</div>
      <p>
        Возможность приобретения напитков со статусом “нет в наличии” можно обсудить с нашими консультантами:
      </p>
      <p style="margin-top: 1em">
        <a href="tel:+78002224089" class="phone-1">8 (800) 222-40-89</a> (звонок бесплатный), <a href="tel:+74951090969" class="phone-7">+7 (495) 109-09-69</a>.
      </p>
    </div>
  </div>

  <div class="group s14 m80" style="line-height: 1.5">
    <div class="l-main">
      <img src="/i/howtobuy-icon-1.png" alt="" class="m20" />
      <div class="info--caption no-margin">Оплата</div>
      <p>
        Вы можете оплатить покупку наличными.
      </p>
      <p>
        Если для вас предпочтителен безналичный расчет, обратитесь к нашему консультанту<br>
        <a href="tel:+78002224089" class="phone-1">8 (800) 222-40-89</a> (звонок бесплатный), <a href="tel:+74951090969" class="phone-7">+7 (495) 109-09-69</a>.<br>
        Он подготовит все необходимые документы.
      </p>
    </div>

    <div class="r-main">
      <img src="/i/howtobuy-icon-2.png" alt="" class="m20" />
      <div class="info--caption no-margin">Доставка</div>
      <p>
        <span class="bb uppercase">В пределах МКАД:</span>
      </p>
      <ul class="no-margin">
        <li>бесплатно - для заказа от 2 000 руб и более</li>
        <li>350 руб - если стоимость Вашего заказа менее 2 000 руб.</li>
      </ul>
      <p>
        <span class="bb uppercase">Доставка за МКАД:</span><br>
        Независимо от суммы заказа к стоимости доставки прибавляется 30 руб. за каждый километр от МКАД в пределах Московской области.
        Доставка в регионы осуществляется транспортными компаниями. Условия уточнит менеджер.
      </p>
    </div>
  </div>
</div>

<div class="wrapper text-container m80">
  <?php echo $model->content?>
</div>

<div class="blog-wrapper text-container info-text-container m90 s18" style="line-height: 1.5">
  <div class="bb info-subcaption m50">
    Компания Kupimvamvino осуществляет услуги консультации и доставки<br>
    и работает в строгом соответствии с законами Российской Федерации:
  </div>

  <div class="group">
    <div class="l-main">
      <p style="padding-left: 80px; padding-top: 15px; padding-bottom: 15px; background: url(/i/howtobuy-icon-3.png) no-repeat 0 50%">
        Не доставляет алкоголь в ночное время
      </p>
    </div>
    <div class="r-main">
    <p style="padding-left: 80px; padding-top: 15px; padding-bottom: 15px; background: url(/i/howtobuy-icon-4.png) no-repeat 0 50%">
        Не доставляет алкоголь несовершеннолетним
      </p>
    </div>
  </div>
  <div class="group">
    <div class="l-main">
      <p style="padding-left: 80px; padding-top: 15px; padding-bottom: 15px; background: url(/i/howtobuy-icon-5.png) no-repeat 0 50%">
        Не осуществляет дистанционную продажу<br>
        (все сделки купли-продажи осуществляются исключительно на территории розничных магазинов)
      </p>
    </div>
    <div class="r-main">
    <p style="padding-left: 80px; padding-top: 15px; padding-bottom: 15px; background: url(/i/howtobuy-icon-6.png) no-repeat 0 50%">
        Доставка осуществляется на основании<br> доверенности и договора поручения
      </p>
    </div>
  </div>
</div>