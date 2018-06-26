<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="info-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Рассрочка без % и комиссии от банка Тинькофф')?></h1>
  </div>

  <div class="wrapper text-center">
    <div class="credit-address">
      Предоставляется в шоурум компании Обойма по адресу:
      <span>Москва, м. Бауманская, ул. Ф. Энгельса, д. 75, стр. 11,</span>
      <span>Бизнес-Центр &laquo;Пальмира&raquo;, 1 этаж.</span>
    </div>
  </div>

  <section class="info-page--section info-page--section_blue">
    <div class="wrapper">
      <div class="credit-features-caption h1 text-center">От 3 000 до 100 000 рублей за 11 минут</div>
      <div class="credit-features">
        <div class="item item_1">
          <div class="item--icon"></div>
          <div class="item--caption">Оформление заявки<br> (анкеты) в шоуруме</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_2">
          <div class="item--icon"></div>
          <div class="item--caption">Банк Tinkoff<br> принимает решение</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_3">
          <div class="item--icon"></div>
          <div class="item--caption">Рассрочка<br> платежа</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_4">
          <div class="item--icon"></div>
          <div class="item--caption">Сумма от 3 000 ₽<br> до 100 000 ₽</div>
        </div>
      </div>
    </div>
  </section>

  <section class="info-page--section">
    <div class="wrapper">
      <div class="credit-table-caption h1 text-center">Размер первоначального взноса,<br> без процентов и комиссии банка</div>
      <div class="credit-table-section">
        <div class="credit-table-icon">Нужны только<br> паспорт и телефон</div>
        <div class="credit-table-group">
          <table class="credit-table">
            <tr>
              <th>Срок рассрочки</th>
              <td>от 3 до 7 мес.</td>
              <td>10 мес.</td>
              <td>12 мес.</td>
              <td>24 мес.</td>
            </tr>
            <tr>
              <th>Первоначальный взнос,<br> % от покупки</th>
              <td>0%</td>
              <td>20%</td>
              <td>31%</td>
              <td>61%</td>
            </tr>
          </table>
          <ul>
            <li>При одобрении Банком Tinkoff заказ уходит в работу в течение 1 рабочего дня!</li>
            <li>Возможно досрочное погашение без каких-либо комиссий и плат.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="info-page--section info-page--section_blue">
    <div class="wrapper">
      <div class="credit-steps-caption h1 text-center">Процесс оформления рассрочки</div>
      <div class="credit-steps">
        <div class="item item_1">
          <div class="item--icon"></div>
          <div class="item--caption">Клиент приходит в шоурум<br> компании Обойма в Москве<br> с паспортом и телефоном</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_2">
          <div class="item--icon"></div>
          <div class="item--caption">Выбирает товары и заполняет<br> заявку на кредит с нашим<br> менеджером</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_3">
          <div class="item--icon"></div>
          <div class="item--caption">За 40 секунд клиент получает<br> решение от банка Тинькофф</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_4">
          <div class="item--icon"></div>
          <div class="item--caption">Затем на месте<br> подписывает договор</div>
        </div>
        <div class="items-separator"></div>
        <div class="item item_5">
          <div class="item--icon"></div>
          <div class="item--caption">Клиенту на почту приходит<br> информация по погашению<br> в любой из 300 000 точек<br> партнеров, без комиссии</div>
        </div>
      </div>
    </div>
  </section>

  <section class="info-page--section">
    <div class="wrapper">
      <div class="credit-contact-caption h1 text-center">Контактная информация</div>

      <div class="credit-contact--content">
        <div class="credit-contact--column">
          <?php if( ViewHelper::contact() ) {?>
            <div class="credit-contact--phones">
              <?php foreach(ViewHelper::phones() as $phone) {?>
                <div class="item">
                  <a href="tel:<?php echo $phone->getClearPhone();?>">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a>
                </div>
              <?php }?>
            </div>
          <?php } ?>
          <div class="credit-contact--messengers">
            <a class="item item_whatsapp" href=""></a>
            <a class="item item_viber" href=""></a>
            <a class="item item_telegram" href=""></a>
          </div>
        </div>

        <div class="credit-contact--column">
          <div class="credit-contact--address">
            г. Москва, Басманный район, ул.&nbsp;Ф.&nbsp;Энгельса, д. 75, стр. 11,<br>
            Бизнес-центр &laquo;Пальмира&raquo;, 1 этаж
          </div>
          <div class="credit-contact--worktime">
            Режим работы: 10:00 - 19:00, сб-вс: 11:00 - 17:00
          </div>
        </div>

        <div class="credit-contact--column">
          <div class="credit-contact--parking">
            <p>Для наших клиентов Шоурум в Москве зарезервированы парковочные места №26, 28.</p>
            <p>Позвоните, находясь перед шлагбаумом, слева от входа в БЦ Пальмира, мы вас встретим.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="company-features">
    <div class="company-features--caption"><span>Наши преимущества</span></div>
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
</div>
