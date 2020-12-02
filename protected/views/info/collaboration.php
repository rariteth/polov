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

    <h1 class="caption info-page__caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  </div>

  <div class="collaboration-header">
    <div class="wrapper">
      <div class="text-container">
        <p>
          <span class="big-text">Стратегия нашей компании&nbsp;&mdash; обоюдное развитие:</span><br>
          стремимся быть узнаваемым и&nbsp;прогрессивным брендом для покупателей, ценным и&nbsp;надежным партнером&nbsp;&mdash; для поставщиков.
        </p>
      </div>
    </div>
  </div>
  <div class="collaboration-content">
    <div class="wrapper">
      <div class="item mobile-spoiler js-spoiler">
        <div class="item__caption js-toggle-mobile-spoiler">Сотрудничество с новыми поставщиками<i class="icon"></i></div>
        <div class="item__text mobile-spoiler__body js-spoiler-body">
          Приглашаем к&nbsp;сотрудничеству поставщиков инновационных отделочных материалов: напольных покрытий, террасной доски, стеновых панелей. Ваши товары будут представлены в&nbsp;наших салонах и&nbsp;в&nbsp;каталоге, где их&nbsp;увидят <span class="bb">более 50&nbsp;000 посетителей ежемесячно.</span>
        </div>
      </div>
      <div class="item mobile-spoiler js-spoiler">
        <div class="item__caption js-toggle-mobile-spoiler">Сотрудничество с&nbsp;дизайнерами, прорабами, архитекторами<i class="icon"></i></div>
        <div class="item__text mobile-spoiler__body js-spoiler-body">
          Предлагаем выгодные условия сотрудничества для дизайнеров интерьера, архитекторов, руководителей строительных бригад. В&nbsp;вашем распоряжении современный салон для работы с&nbsp;клиентами, а&nbsp;также образцы для выезда на&nbsp;объект.<br>
          <span class="bb">Работаем по&nbsp;системе выплаты комиссионных</span> (наличный и&nbsp;безналичный расчёт).
        </div>
      </div>
      <div class="item mobile-spoiler js-spoiler">
        <div class="item__caption js-toggle-mobile-spoiler">Участие в&nbsp;ТВ-проектах, размещение статей на&nbsp;информационных ресурсах<i class="icon"></i></div>
        <div class="item__text mobile-spoiler__body js-spoiler-body">
          У&nbsp;вас есть заинтересованная аудитория? <span class="bb">У&nbsp;нас есть экспертный контент, наработки и&nbsp;опыт, которым мы&nbsp;готовы поделиться!</span> Информационные статьи, фотоотчеты с&nbsp;объектов, лайфхаки, актуальные инструкции по&nbsp;выбору, укладке и&nbsp;уходу за&nbsp;напольными и&nbsp;настенными покрытиями. Рассмотрим любые форматы сотрудничества, которые будут полезны конечному потребителю.
        </div>
      </div>
    </div>
  </div>
  <div class="wrapper">
    <section class="feedback-section feedback-section--with-bg" id="service-order">
      <div class="subcaption">Свяжитесь с нами</div>
      <form class="form one-column-form" action="/" method="post">
        <div class="form-row form-row--huge-margin">
          <div class="form-label form-label--big">
            <label>Выберите категорию</label>
          </div>
          <div class="form-field">
            <select>
              <option value="1">Сотрудничество с новыми поставщиками</option>
              <option value="2">Сотрудничество с&nbsp;дизайнерами, прорабами, архитекторами</option>
              <option value="3">Участие в&nbsp;ТВ-проектах, размещение статей на&nbsp;информационных ресурсах</option>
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
          <input class="submit-button" type="submit" value="Отправить форму">
        </div>
      </form>
    </section>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
