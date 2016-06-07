<?php
/**
 * @var FController $this
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper service-page">
  <div class="group normal-m">
    <div class="services-container fl">
      <div class="service">
        <div class="inner">
          <div class="service--caption">
            Хранение<br />
            велосипеда<br />
            &laquo;Семейный тариф&raquo;
          </div>
          <div class="service--price">
            5 месяцев <span>708 руб.</span>
          </div>
        </div>
      </div>
    </div>

    <div class="text-container">
      <h1 class="h1 uppercase normal-m mobile-m0">Хранение велосипеда "Семейный тариф"</h1>

      <p class="double-m">2 взрослых велосипеда + детский бесплатно</p>
      <p>1 месяц - 900 рублей</p>
      <p>2 месяца - 2025 рублей</p>
      <p>5 месяцев - 3150 рублей (стоимость одного месяца - 630 руб.!)</p>
      <p>Доставка велосипедов от дома до склада - 500 рублей</p>
      <p>Доставка велосипедов от склада до дома - 500 рублей</p>
    </div>
  </div>

  <div class="h1 uppercase normal-m">Заявка на услугу</div>
  <form class="form two-columns-form service-form double-m" action="/" method="post">
    <div class="form-row">
      <div class="form-label">
        <label class="required" for="service-name">Имя:<span class="required">*</span></label>
      </div>
      <div class="form-field">
        <input type="text" class="inp" id="service-name" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-label">
        <label for="service-mail">E-mail:</label>
      </div>
      <div class="form-field">
        <input type="email" class="inp" id="service-mail" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-label">
        <label for="service-city">Город:</label>
      </div>
      <div class="form-field third-width">
        <div class="gray-select">
          <select>
            <option>Москва</option>
            <option>Санкт-Петербург</option>
            <option>Воронеж</option>
            <option>Тула</option>
          </select>
        </div>
      </div>
    </div>
    <div class="form-submit">
      <input type="submit" class="btn green-btn h33btn p12btn s18" value="Отправить" />
    </div>
  </form>
</div>