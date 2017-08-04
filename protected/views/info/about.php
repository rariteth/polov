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

<div class="about">
  <div class="about--header">
    <div class="blog-wrapper">
      <h1 class="h1"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
      <div class="about-header--text">
        <p>
          Мир вин и других алкогольных напитков многообразен и удивителен.
        </p>
        <p>
          Мы погрузим Вас в него ровно настолько,<br>
          насколько Вы сами этого хотите.
        </p>

        <a href="#responses" class="responses-link js-scroll-to">Оставьте свой отзыв</a>
      </div>
    </div>
  </div>

  <div class="about--section-1">
    <div class="blog-wrapper text-container info-text-container">
      <div class="info--caption">Вино для<br> любого случая</div>
      <p>
        Нужно вино для романтического ужина?<br>
        Какое-нибудь полусладкое и обязательно хорошее?<br>
        Обещаем, Вы останетесь довольны!
      </p>
      <div class="info--caption">Вино<br> с историей</div>
      <p>
        Тем, кому интересно,<br>
        расскажем историю и особенности выбранного напитка &mdash;<br>
        будет чем удивить друзей.
      </p>
    </div>
  </div>

  <div class="about--section-2">
    <div class="blog-wrapper text-container info-text-container">
      <div class="inner">
        <div class="info--caption">Вино с высоким<br> рейтингом</div>
        <p>
          Не хотите переплачивать<br>
          за разрекламированные бренды?<br>
          Мы подскажем прекрасные недорогие вина<br>
          с высоким рейтингом.
        </p>
      </div>
    </div>
  </div>

  <div class="about--section-3">
    <div class="blog-wrapper text-container info-text-container">
      <div class="inner">
        <div class="info--caption">Вино<br> от сомелье</div>
        <p>
          А тем, кто устал от некомпетентности<br>
          масс-маркетных продавцов,<br>
          предложим беседу с профессиональным сомелье<br>
          и привезем именно то, что вы хотели бы!
        </p>
        <div class="info--caption">Что-то другое?</div>
        <p>
          Рассчитать банкетное меню?<br>
          Подобрать подарок?
        </p>
        <p>
          <a href="#callback-popup" class="btn js-overlay">Расскажите нам</a>
        </p>
      </div>
    </div>
  </div>

  <div class="about--section-4">
    <div class="blog-wrapper text-container info-text-container">
      <div class="inner">
        <div class="info--caption">Наша<br> миссия</div>
        <p>
          Наша миссия заложена в названии.<br>
          Мы KupimVamVino именно то,<br>
          которое Вы хотите.
        </p>
        <p>
          Ваша задача &mdash;<br>
          наслаждаться моментом<br>
          и отличным напитком.
        </p>
      </div>
    </div>
  </div>

  <div class="about--section-5">
    <div class="blog-wrapper text-container info-text-container">
      <div class="info--caption">Сервис</div>
      <!--noindex!-->
      <p>
        Kupimvamvino не обычный магазин.<br>
        Проанализировав российский алкогольный рынок, мы поняли, чего в нем не хватает. Сервиса.<br>
        В гипермаркетах и крупных алкогольных сетях, в магазинчиках “у дома” вы вряд ли встретите профессионального сомелье. А специализированные интернет-ресурсы осуществляют только консультацию, предлагая Вам ехать за покупкой в офлайн-магазин<br>
        (ведь дистанционная продажа алкоголя в России запрещена).
      </p>
      <!--/noindex-->
      <div class="infographic">
        <div class="infographic--left">
          Мы<br> не продаем<br> алкоголь.<br> <span class="bb">Мы продаем<br> сервис.</span><br>
          Наши сомелье<br> помогут вам<br> разобраться<br> в винном<br> многообразии.
        </div>
        <div class="infographic--right">
          <div class="item item-1">
            <div class="item--caption">
              <div class="item--number"><span>1</span></div>
              <span>Вино</span>
            </div>
            <div class="item--content">
              <div class="item--icon"><img src="/i/about-icon-1.png" alt="" /></div>
              <div class="item--text">
                Не хотите разбираться - "переведем" любое<br>
                высказанное на словах пожелание в<br>
                конкретный напиток.
              </div>
            </div>
          </div>
          <div class="item item-2">
            <div class="item--caption">
              <div class="item--number"><span>2</span></div>
              <span>Цена</span>
            </div>
            <div class="item--content">
              <div class="item--icon"><img src="/i/about-icon-2.png" alt="" /></div>
              <div class="item--text">
                Мы знаем о ценах на винном рынке все.<br>
                Работая напрямую с импортерами, наши<br>
                эксперты отобрали лучший ассортимент вина<br>
                и могут купить Вам его по лучшей цене.
              </div>
            </div>
          </div>
          <div class="item item-3">
            <div class="item--caption">
              <div class="item--number"><span>3</span></div>
              <span>Доставка</span>
            </div>
            <div class="item--content">
              <div class="item--icon"><img src="/i/about-icon-3.png" alt="" /></div>
              <div class="item--text">
                Надежные и быстрые курьеры, которых мы<br>
                тщательно отбираем, доставят заказ в удобное<br>
                вам место.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="blog-wrapper text-container info-text-container">
    <div class="info--caption">Ваши отзывы<br> мотивируют нас</div>
    <p>
      Если Вам понравилась покупка в нашем магазине, оставьте небольшой <a href="#responses" class="js-scroll-to">отзыв</a>.<br>
      Это очень мотивирует нашу команду!
    </p>
    <p>
      Если же Вы наоборот недовольны качеством обслуживания или у Вас есть предложения по работе магазина, присылайте их в Службу Контроля Качества: <a href="mailto:kontrol@kupimvamvino.ru">kontrol@kupimvamvino.ru</a><br>
      Будем благодарны за обратную связь
    </p>
    <div id="responses">
      <?php echo Yii::app()->cackle->reviews($model);?>
    </div>
  </div>
</div>