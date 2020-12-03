<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page about-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="caption info-page__caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <div class="about-page__header">

      <div class="about-page__header-content">
        <div class="item">
          <div class="item__header">
            <div class="item__description">Учредитель компании</div>
            <div class="item__name">Никитенко Илья</div>
            <div class="item__subcaption">
              Что главное в моей работе? <span class="sb">Ответственность!</span>
            </div>
          </div>
          <div class="item__content">
            <div class="text-container">
              <p>
                Взяв на&nbsp;себя ответственность советовать что-то клиентам,<br class="not-small-mobile">
                перенёс это в&nbsp;дисциплину ведения бизнеса.<br>
                <span class="bb">В&nbsp;ответственность перед сотрудниками, перед самим собой.</span>
              </p>
              <p>
                <span class="bb">&laquo;Вам необязательно приезжать к&nbsp;нам в&nbsp;салон, чтобы выбрать и&nbsp;заказать у&nbsp;нас напольные покрытия&raquo;</span>&nbsp;&mdash; мы&nbsp;проделали огромную работу, чтобы наши менеджеры могли говорить это клиентам.
              </p>
              <p>
                Философия нашей компании:<br>
                <span class="bb big-text orange">
                  Использовать комплекс традиций и&nbsp;инноваций<br class="not-small-mobile">
                  для достижения высокого уровня сервиса.
                </span>
              </p>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="item__header">
            <div class="item__description">Учредитель компании</div>
            <div class="item__name">Сидорова Виктория</div>
            <div class="item__subcaption">
              Мы хотим быть успешны,<br class="only-small-mobile"> <span class="sb">но не любой ценой!</span>
            </div>
          </div>
          <div class="item__content">
            <div class="text-container">
              <p>
                А&nbsp;для того, чтобы мы&nbsp;успешно развивались, нам нужны&nbsp;вы, наши покупатели! <span class="bb">Мы&nbsp;стараемся учитывать все ваши интересы и&nbsp;пожелания, оказать вам максимальную помощь и&nbsp;поддержку!</span>
              </p>
              <p>
                Мы&nbsp;следим за&nbsp;качеством и&nbsp;оптимизируем цены! Мы&nbsp;ждем каждого из&nbsp;вас, даже если вы&nbsp;звоните просто проконсультироваться!<br>
                <span class="bb">Вы&nbsp;просто приходите и&nbsp;убедитесь сами!</span>
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="about-page__header-image js-about-fixed-image">
        <img src="/i/about.jpg" alt="">
      </div>

    </div>

    <div class="about-page__quote about-page__quote--big">
      Если мы&nbsp;не&nbsp;смогли помочь вам с&nbsp;выбором, значит зря вышли на&nbsp;работу!
    </div>

    <div class="about-page__content text-container">
      <p class="sb big-text">
        Ежедневно, с&nbsp;2012&nbsp;года, наш магазин открывает свои двери,<br class="not-small-mobile">
        чтобы&nbsp;Вы посетили нас и&nbsp;совершили приятную покупку.
      </p>
      <hr>
      <p class="big-text">
        За&nbsp;свою, почти десятилетнюю историю, мы&nbsp;накопили большой<br class="not-small-mobile">
        опыт в&nbsp;работе с&nbsp;отделочными материалами, и&nbsp;являемся<br class="not-small-mobile">
        <span class="bb">экспертами в&nbsp;следующих направлениях:</span>
      </p>
      <div class="categories-list">
        <a class="item" href="">
          <div class="item__image">
            <img src="/i/catalogue-1.svg" alt="">
          </div>
          <div class="item__caption">Виниловые полы</div>
        </a>
        <a class="item" href="">
          <div class="item__image">
            <img src="/i/catalogue-2.svg" alt="">
          </div>
          <div class="item__caption">Пробковые покрытия</div>
        </a>
        <a class="item" href="">
          <div class="item__image">
            <img src="/i/catalogue-3.svg" alt="">
          </div>
          <div class="item__caption">Стеновые панели</div>
        </a>
        <a class="item" href="">
          <div class="item__image">
            <img src="/i/catalogue-4.svg" alt="">
          </div>
          <div class="item__caption">Товары для террас</div>
        </a>
      </div>
      <p class="big-text">
        Поделимся этим опытом с&nbsp;каждым из&nbsp;Вас.<br>
        Дадим профессиональную консультацию по&nbsp;характеристикам товара и&nbsp;по&nbsp;его укладке <span class="bb">(даже если вы&nbsp;купили его не&nbsp;у&nbsp;нас!)</span>.
      </p>
      <p>&nbsp;</p>
      <p class="caption">Почему мы?</p>
      <ol>
        <li>Постоянно &laquo;мониторим&raquo; рынок с&nbsp;целью поиска новинок с&nbsp;уникальными характеристиками и&nbsp;доступной ценой.</li>
        <li>Новые бренды проходят тщательный отбор, прежде чем попасть в&nbsp;наш ассортимент. Поставщики соответствуют важным критериям: подтверждённое качество, широкий ассортимент, большой склад.</li>
        <li>Собираем в&nbsp;наших салонах только самые красивые образцы покрытий.</li>
      </ol>
      <p>&nbsp;</p>
      <p class="big-text">
        Работаем по-новому, исходя из&nbsp;реалий современного рынка.<br class="not-small-mobile">
        <span class="bb">Используем на&nbsp;сайте все самые современные технологии для вашего удобства.</span>
      </p>
      <ul class="small-text" style="max-width: 560px">
        <li>Онлайн-помощник для быстрого подбора</li>
        <li>Удобный калькулятор для расчёта не&nbsp;только количества упаковок, но&nbsp;и&nbsp;сопутствующих товаров для укладки</li>
        <li>Предлагаем готовые идеи дизайна с&nbsp;применением наших материалов</li>
      </ul>
      <p>&nbsp;</p>
    </div>

    <div class="about-page__quote">
      Отличное знание рынка даёт нам возможность найти для вас &laquo;тот самый&raquo; вариант. И&nbsp;он&nbsp;не&nbsp;заставит вас выйти за&nbsp;рамки бюджета.<br>
      Именно так ежедневно мы&nbsp;помогаем нашим клиентам превратить процесс покупки в&nbsp;разумное инвестирование.
    </div>

    <div class="about-page__content text-container">
      <p class="caption">Развиваем сервис</p>
      <ul class="small-text">
        <li>Оптимизируем логистические возможности и&nbsp;берём на&nbsp;себя расходы по&nbsp;доставке. Осуществляем бесплатную доставку не&nbsp;только по&nbsp;Москве и&nbsp;области, но&nbsp;и&nbsp;по&nbsp;всей России.</li>
        <li>Экономим ваше время&nbsp;&mdash; привозим образцы покрытий на&nbsp;ваш объект.</li>
        <li>Подбираем декоры по&nbsp;вашему запросу, отправляем фото.</li>
        <li>Осуществляем профессиональную укладку полного цикла (от&nbsp;демонтажа до&nbsp;реставрации) всех предлагаемых покрытий (даже если вы&nbsp;приобрели их&nbsp;не&nbsp;у&nbsp;нас!).<br> В&nbsp;качестве подтверждения&nbsp;&mdash; раздел с&nbsp;фотографиями реализованных проектов.</li>
        <li>Обеспечиваем бесплатное длительное хранение ваших заказов на&nbsp;нашем складе.</li>
        <li>К&nbsp;вашим услугам наш московский салон с&nbsp;удобной парковкой, работающий ежедневно.</li>
      </ul>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
    </div>

    <div class="caption">Наши сотрудники</div>
    <div class="about-page__personnel">
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Цукур Оксана</div>
        <div class="item__description">Менеджер</div>
      </div>
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Бондаренко Валентин</div>
        <div class="item__description">Менеджер</div>
      </div>
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Зарубин Юрий</div>
        <div class="item__description">Менеджер</div>
      </div>
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Шматова Анастасия</div>
        <div class="item__description">Логист</div>
      </div>
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Лавронов Вячеслав</div>
        <div class="item__description">Водитель-экспедитор</div>
      </div>
      <div class="item">
        <div class="item__image"><img src="/i/person-placeholder.png" alt=""></div>
        <div class="item__name">Добров Артём</div>
        <div class="item__description">Водитель-экспедитор</div>
      </div>
    </div>

    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p class="not-small-mobile">&nbsp;</p>

    <section class="feedback-section feedback-section--with-bg">
      <div class="subcaption">Свяжитесь с нами</div>
      <form class="form one-column-form" action="/" method="post">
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
        <div class="form-row form-row--huge-margin">
          <div class="form-label">
            <label>E-mail*</label>
          </div>
          <div class="form-field">
            <input class="inp" type="email">
          </div>
        </div>
        <div class="form-row">
          <div class="form-label form-label--big">
            <label>Оставьте комментарий</label>
          </div>
          <div class="form-field">
            <textarea class="textarea" rows="3"></textarea>
          </div>
        </div>
        <div class="form-submit">
          <input class="submit-button" type="submit" value="Отправить форму">
        </div>
      </form>
    </section>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var $aside = $('.js-about-fixed-image');

    if ($aside.length && $(window).width() > 812) {
      // var PANEL_OFFSET_TOP = IS_TABLET_WIDTH ? 5 + $('.header').height() : 25;
      var PANEL_OFFSET_TOP = $('.header').height();
      var PANEL_OFFSET_BOTTOM = 25;
      var $container = $aside.parent();
      var asideHeight = $aside.outerHeight() + PANEL_OFFSET_BOTTOM;
      var asidePosition = $aside.offset().top;
      var bottomLimit = $container.offset().top + $container.height();
      var maxOffset = bottomLimit - asideHeight;

      $(window).on('resize', function() {
        asideHeight = $aside.outerHeight() + PANEL_OFFSET_BOTTOM;
        asidePosition = $aside.offset().top;
        bottomLimit = $container.offset().top + $container.height();
        maxOffset = bottomLimit - asideHeight;
      });

      $(window).on('scroll.image-scroll', function() {
        var scroll_top = $(window).scrollTop();
        var offset = scroll_top - asidePosition + PANEL_OFFSET_TOP;

        if (offset < 0) {
          $aside.css('top', 0);
        } else if (offset >= 0) {
          if (scroll_top < maxOffset - PANEL_OFFSET_TOP) {
            $aside.css('top', offset);
          } else {
            $aside.css('top', maxOffset - asidePosition);
          }
        }
      });
    }
  });
</script>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
<?php Yii::app()->css->head('about-critical.css')?>
