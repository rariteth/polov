<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="contact-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="contact-page--caption"><h1 class="h1"><?php echo Yii::app()->meta->setHeader('  Контакты')?></h1></div>

  <div class="contact-page--map">
    <?php echo $model->map?>

    <div class="contact-page--info">
      <?php if( $phones = $model->getFields('phones') ) { ?>
        <div class="contact-page--group contact-page--group_phones">
          <?php foreach($phones as $phone) { ?>
            <p class="item"><?php echo $phone->value?> <?php echo $phone->description?></p>
          <?php } ?>
        </div>
      <?php } ?>

      <?php if( $messengers = $model->getFields('messengers') ) { ?>
        <div class="contact-page--group contact-page--group_messengers">
          <?php foreach($messengers as $item) { ?>
            <a class="item item_<?php echo $item->value?>" href="<?php echo $item->description?>"></a>
          <?php } ?>
        </div>
      <?php } ?>

      <div class="contact-page--group contact-page--group_address">
        <?php echo $model->address?>
      </div>

      <?php if( $work_hours = $model->getFields('work_hours') ) { ?>
        <div class="contact-page--group contact-page--workhours">
          <?php foreach($work_hours as $item) { ?>
            <div class="item">
              <?php echo $item->value?>
              <?php echo $item->description?>
            </div>
          <?php } ?>
        </div>
      <?php } ?>

      <a class="contact-page--scheme-link js-scroll-to" href="#scheme-section">Схема проезда</a>
    </div>
  </div>

  <div class="contact-page--requisites">
    <div class="wrapper">
      <div class="contact-page--requisites-caption h2 text-center">Реквизиты компании</div>
      <div class="contact-page--requisites-content">
        <?php /*
        <p>
          Общество с ограниченной ответственностью «Обойма»
        </p>
        <ul>
          <li>
            Адрес: фактический/юридический: г. Москва, м. Бауманская,<br>
            ул. Ф. Энгельса, д. 75, стр. 11<br>
            Бизнес-Центр «Пальмира», 1 этаж.
          </li>
          <li>
            ОКАТО 18104390<br>
            ОГРН 1137746778069<br>
            ИНН 7701369173/КПП 770101001<br>
            БИК 044525201<br>
            к/с 30101810000000000201<br>
            р/с 40702810342100000054 в ОАО АКБ «Авангард» г. Москва
          </li>
        </ul>
        */ ?>
        <?php echo $model->notice?>
      </div>
    </div>
  </div>
</div>

<section class="scheme-section" id="scheme-section">
  <div class="scheme-section--caption h2 text-center">
    Схема проезда <button class="print-btn only-desktop js-print-scheme">Распечатать</button>
  </div>
  <div class="scheme-section--content">
    <div class="wrapper text-center">
      <img src="/i/roadscheme.png" alt="" id="roadscheme" />
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      $('.js-print-scheme').click(function() {
        var print_window = window.open(document.getElementById('roadscheme').src, '_blank');
        print_window.onload = function() {
          print_window.print();
          print_window.close();
        };
      });
    });
  </script>
</section>

<section class="company-features">
  <div class="h2 text-center m50">Наши преимущества</div>
  <div class="wrapper">
    <ul class="company-features--list">
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-1.svg" alt="" />
        </div>
        <div class="item--text">
          14 лет опыта, огромный ассортимент и&nbsp;отлаженная логистика
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-2.svg" alt="" />
        </div>
        <div class="item--text">
          Оперативное sms и&nbsp;e-mail информирование на&nbsp;всех этапах
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-3.svg" alt="" />
        </div>
        <div class="item--text">
          Быстрая доставка по&nbsp;Москве и&nbsp;всей России
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-4.svg" alt="" />
        </div>
        <div class="item--text">
          Предоставляем контакты профессиональных бригад по&nbsp;поклейке обоев
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-5.svg" alt="" />
        </div>
        <div class="item--text">
          Вопросы возможного заводского брака решаем в&nbsp;пользу клиентов
        </div>
      </li>
    </ul>
  </div>
</section>

<?php $this->renderPartial('/_designers')?>

<div class="info-page--form info-page--form_contact">
  <div class="bookmarks-page--caption">
    <div class="h1">Напишите нам</div>
  </div>
  <div class="wrapper wrapper_small">
    <div class="bookmarks-page--form-container">
      <form class="form one-column-form feedback-form" action="/" method="post">
        <div class="form-row">
          <div class="form-field">
            <input class="inp" type="text" placeholder="Ваше имя" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input class="inp" type="text" placeholder="Email или телефон" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <textarea class="textarea" rows="4" placeholder="Текст сообщения"></textarea>
          </div>
        </div>
        <div class="form-submit">
          <button class="submit-button">Отправить</button>
        </div>
      </form>

      <div class="bookmarks-page--form-description">
        <span>
          Отправьте запрос<br>
          и получите дополнительную скидку!
        </span>
        Наши менеджеры оперативно сообщат о&nbsp;наличии, условия, сроки доставки в Ваш город и индивидуальное предложение, в зависимости от суммы заказа.
      </div>
    </div>
  </div>
</div>
