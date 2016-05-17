<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderOverride('_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase"><?php echo Yii::app()->meta->setHeader('Корзина')?></h1>
</div>

<div class="relative">
  <div class="light-gray-body basket-first-step relative">
    <div class="wrapper">
      <div class="basket-left-col">
        <div class="normal-m">
          <?php
            $this->widget('FListView', array(
              'tagName' => null,
              'itemView' => 'products/_product_block',
              'template' => $this->renderPartial('products/_products', $_data_, true),
              'dataProvider'=> new FArrayDataProvider($this->basket, array('pagination' => false)),
            ));
          ?>
        </div>

        <div class="group">
          <div class="l-main basket-gifts-container">
            <div class="basket-gifts-caption group normal-m">
              <div class="fl bb">+ Подарки</div>
              <div class="fr">на общую сумму 20 000 <span class="nocase">руб.</span></div>
            </div>

            <div class="basket-gift">
              <div class="basket-gift--image">
                <img src="/f/product/acs-1.jpg" alt="" />
              </div>
              <a href="" class="basket-gift--name">
                Джерси CUBE Roundneck Jersey L/S Action Team
              </a>
            </div>

            <div class="basket-gift">
              <div class="basket-gift--image">
                <img src="/f/product/acs-2.jpg" alt="" />
              </div>
              <a href="" class="basket-gift--name">
                Носки CUBE Race Cut Sock LTD
              </a>
            </div>

            <div class="basket-gift">
              <div class="basket-gift--image">
                <img src="/f/product/acs-3.jpg" alt="" />
              </div>
              <a href="" class="basket-gift--name">
                Джерси CUBE Roundneck Jersey L/S Action Team
              </a>
            </div>

            <div class="basket-gift">
              <div class="basket-gift--image">
                <img src="/f/product/acs-4.jpg" alt="" />
              </div>
              <a href="" class="basket-gift--name">
                Носки CUBE Race Cut Sock LTD
              </a>
            </div>
          </div>

          <div class="basket-services-container r-main">
            <div class="h1 half-m uppercase">Услуги сборки и хранения</div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Первое ТО
              </div>
              <div class="service--price">0 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>

            <div class="service">
              <div class="service--name">
                <div class="s11 nocase nn">Арт. УТ-00001863</div>
                Хранение велосипеда "Семейный тариф" 5 месяцев
              </div>
              <div class="service--price">2 708 руб.</div>
              <a href="" class="btn white-contour-btn h36btn p40btn s20 uppercase light">Купить</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="basket-second-step">
    <div class="wrapper">
      <div class="basket-left-col">
        <form class="form two-columns-form basket-form" action="/" method="post">
          <fieldset class="level-1-paddings">
            <legend class="h1 uppercase">Информация о покупателе</legend>

            <div class="form-row">
              <label class="form-label required" for="order-name">Имя:<span class="required">*</span></label>
              <div class="form-field">
                <input type="text" class="inp" id="order-name" />
              </div>
            </div>

            <div class="form-row">
              <label class="form-label" for="order-mail">E-mail:</label>
              <div class="form-field">
                <input type="email" class="inp" id="order-mail" />
              </div>
            </div>

            <div class="form-row">
              <label class="form-label required" for="order-phone">Телефон:<span class="required">*</span></label>
              <div class="form-field">
                <input type="tel" class="inp" id="order-phone" />
              </div>
            </div>

            <div class="form-hint">
              <span class="required">*</span> - поля обязательны для заполнения
            </div>
          </fieldset>

          <fieldset class="level-1-paddings">
            <legend class="h1 uppercase">Варианты и стоимость доставки</legend>

            <div class="form-row">
              <div class="form-field basket-radio-field">
                <div class="radio-block">
                  <div class="inner">
                    <div class="item--name">Доставка велосипедов по Москве и МО</div>
                    <div class="item--text">
                      1 день <span class="item--price">от 0 руб.</span>
                    </div>
                    <div class="item--more-link">
                      <a href="#delivery-popup-1" class="js-overlay">Подробнее</a>
                    </div>
                    <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-1">
                      <span class="popup--close js-popup-close"></span>
                      <div class="s18 bb uppercase m15 popup--caption">Доставка велосипедов по Москве и МО</div>
                      <div class="text-container normal-m s14">
                        <p>
                          Доставка осуществляется «до двери»: ваш заказ будет доставлен до двери
                          вашей квартиры или офиса.<br />
                          Доставка заказа, включающего велосипед, по Москве − бесплатно в пределах
                          МКАД.<br />
                          Доставка заказа, не включающего велосипед, на сумму от 10 000 руб. −
                          бесплатно в пределах МКАД.<br />
                          Доставка заказа, не включающего велосипед, на сумму до 10 000 руб. −
                          400 руб. в пределах МКАД.<br />
                          Доставка за МКАД − 20 руб/км.
                          Сборка и настройка велосипеда − бесплатно!
                        </p>
                        <p>
                          Если в день доставки связи с клиентом нет, она автоматически переносится
                          на другой день.<br />
                          Продавец оставляет за собой право самостоятельного выбора времени
                          доставки заказа, о чем клиент будет проинформирован водителем с 9 до 12
                          часов в день предполагаемой доставки.
                        </p>
                        <p>
                          В целях безопасности мы осуществляем доставку заказа только на конкретный
                          адрес и НЕ передаём товар на автостоянках, станциях метро и в других
                          общественных местах.
                        </p>
                        <p>
                          Водитель предварительно позвонит и уточнит, готовы ли вы получить заказ.
                        </p>
                        <p>
                          Доставка по Москве и МО осуществляется «до двери» вне зависимости от
                          того, на каком этаже вы живёте и есть ли в доме лифт.
                        </p>
                        <p>
                          Вместе с заказанным товаром вы получите полный комплект документов на
                          велосипед: фирменный гарантийный талон, инструкцию по эксплуатации,
                          товарный и кассовый чек.
                        </p>
                        <p>
                          В случае отказа от товара или его возврата по инициативе покупателя,
                          покупатель обязан компенсировать доставку.
                        </p>
                      </div>
                      <div class="text-center">
                        <a href="#order-delivery-1" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                          Выбрать
                        </a>
                      </div>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-delivery" id="order-delivery-1" />
                    </label>
                  </div>
                </div>

                <div class="radio-block">
                  <div class="inner">
                    <div class="item--name">Доставка велосипедов по России</div>
                    <div class="item--text">
                      Цена по тарифам<br />
                      транспортных компаний
                    </div>
                    <div class="item--more-link">
                      <a href="#delivery-popup-2" class="js-overlay">Подробнее</a>
                    </div>
                    <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-2">
                      <span class="popup--close js-popup-close"></span>
                      <div class="s18 bb uppercase m15 popup--caption">Доставка велосипедов по России</div>
                      <div class="text-container normal-m s14">
                        <p>
                          Стоимость доставки по России платная, по тарифам транспортных компаний.
                        </p>
                        <p>
                          Стоимость доставки до вашего населенного пункта уточняйте у менеджеров
                          по телефону<br />
                          <span class="bb">8 (800) 100-05-03 (с 9 до 22 по московскому времени).
                          Звонок бесплатный.</span>
                        </p>
                        <p>
                          Sportiv сотрудничает с такими крупными перевозчиками как ПЭК, Деловые
                          линии, ФАСТранс и другие.
                        </p>
                        <p>
                          Наши консультанты подберут для вас оптимальный по цене и срокам способ
                          доставки.
                        </p>
                        <p>
                          В регионы велосипеды доставляются частично разобранными с заводскими
                          настройками. Как собрать велосипед из коробки смотрите
                          <a href="" class="bb">здесь</a>
                        </p>
                      </div>
                      <div class="form two-columns-form basket-form normal-m">
                        <div class="form-row">
                          <label class="form-label required" for="order-address">
                            Точный адрес доставки<span class="required">*</span>
                          </label>
                          <div class="form-field">
                            <input type="text" class="inp" id="order-address" />
                          </div>
                        </div>
                      </div>
                      <div class="text-center">
                        <a href="#order-delivery-2" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                          Выбрать
                        </a>
                      </div>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-delivery" id="order-delivery-2" />
                    </label>
                  </div>
                </div>

                <div class="radio-block">
                  <div class="inner">
                    <div class="item--name">Самовывоз из магазина в Москве</div>
                    <div class="item--text">
                      до 3 дней <span class="item--price">Бесплатно</span>
                    </div>
                    <div class="item--more-link">
                      <a href="#delivery-popup-3" class="js-overlay">Подробнее</a>
                    </div>
                    <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-3">
                      <span class="popup--close js-popup-close"></span>
                      <div class="s18 bb uppercase m15 popup--caption">Самовывоз из магазина в Москве</div>
                      <div class="text-container normal-m s14">
                        <p>
                          Теперь вы сами можете забрать свой заказ из
                          <a href="" class="bb">веломагазина Sportiv в Москве</a>.
                        </p>
                        <p>
                          При заказе велосипеда или других велотоваров через сайт или через
                          колл-центр, вы можете выбрать опцию самовывоза из магазина.
                        </p>
                        <p>
                          Мы обязуемся в течение 3 дней (обычно быстрее) доставить ваш заказ в
                          наш магазин в Москве.
                        </p>
                        <p>
                          Заказ будет ждать вас в магазине в течение 1 дня, затем резерв
                          снимается, и товар может быть продан кому-то другому.
                        </p>
                      </div>
                      <div class="text-center">
                        <a href="#order-delivery-3" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                          Выбрать
                        </a>
                      </div>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-delivery" id="order-delivery-3" />
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </fieldset>

          <fieldset class="level-1-paddings">
            <legend class="h1 uppercase">Оплата заказа</legend>

            <div class="form-row">
              <div class="form-field basket-radio-field">
                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon">
                      <img src="/i/pay-icon-1.png" alt="" />
                    </div>
                    <div class="item--name">Оплата наличными при доставке по Москве и в магазине</div>
                    <div class="item--text">
                      <p>
                        Оплата заказа наличными происходит при доставке по Москве или при покупке в
                        наших магазинах велосипедов в Москве.
                      </p>
                      <p>
                        В любой момент до факта оплаты вы можете отказаться от заказа без
                        объяснения причин. При отказе вам придется оплатить доставку.
                      </p>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-payment" id="order-payment-1" />
                    </label>
                  </div>
                </div>

                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon"></div>
                    <div class="item--name">Оплата банковской картой при доставке по Москве</div>
                    <div class="item--text">
                      <p>
                        Платеж будет совершен при помощи мобильного банковского терминала. Без
                        комиссии, оплата в российских рублях.
                      </p>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-payment" id="order-payment-2" />
                    </label>
                  </div>
                </div>

                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon"></div>
                    <div class="item--name">Оплата банковской картой в магазине</div>
                    <div class="item--text">
                      <p>
                        Оплата без комиссии, принимаются карты систем Visa, MasterCard и Maestro.
                        Оплата в российских рублях через защищенное безопасное соединение. Кассир
                        магазина вправе потребовать документ, удостоверяющий личность покупателя
                        при оплате банковской картой.
                      </p>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-payment" id="order-payment-3" />
                    </label>
                  </div>
                </div>

                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon">
                      <img src="/i/pay-icon-2.png" alt="" />
                    </div>
                    <div class="item--name">Оплата по банковским реквизитам</div>
                    <div class="item--text">
                      <p>
                        При оформлении заказа следует выбрать тип оплаты «Безналичный расчет» и
                        получить от менеджера реквизиты либо счет на оплату.
                      </p>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-payment" id="order-payment-4" />
                    </label>
                  </div>
                </div>

                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon">
                      <img src="/i/pay-icon-3.png" alt="" />
                      <img src="/i/pay-icon-4.png" alt="" />
                      <img src="/i/pay-icon-5.png" alt="" />
                    </div>
                    <div class="item--name">
                      Оплата пластиковыми картами <span class="s10 nn">(VISA, Mastercard)</span><br />
                      и электронными деньгами <span class="s10 nn">(через систему Assist)</span>
                    </div>
                    <div class="item--text">
                      <p>
                        При оформлении заказа выбираете соответствующий пункт в типах оплаты.
                        После завершения оформления вас переадресует на страницу оплаты.
                        Оплата картами возможна при заказе доставки курьером в Москве и в
                        офлайн-магазине Sportiv на Ленинском проспекте.
                      </p>
                    </div>
                    <label class="btn gray-contour-btn w150btn h36btn s20 light">
                      <span>Выбрать</span>
                      <span>Выбрано</span>
                      <input type="radio" name="order-payment" id="order-payment-5" />
                    </label>
                  </div>
                </div>

                <div class="radio-block payment">
                  <div class="inner">
                    <div class="item--icon"></div>
                    <div class="item--name">Покупка в кредит</div>
                    <div class="item--text">
                      <p>
                        Вы можете купить велосипед в кредит. Для этого нужно выбрать пункт оплаты
                        Купить в кредит при оформлении заказа, ознакомиться с условиями и заполнить
                        анкету.
                      </p>
                    </div>
                    <a href="" class="btn gray-contour-btn h36btn s20 light simple-link">
                      Подробнее об услуге
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </fieldset>

          <fieldset class="level-1-paddings">
            <legend class="h1 uppercase">Комментарии к заказу</legend>

            <div class="form-row">
              <div class="form-field">
                <textarea class="textarea"></textarea>
              </div>
            </div>
          </fieldset>
        </form>
      </div>
    </div>
  </div>

  <div class="basket-right-panel-wrapper js-basket-right">
    <div class="wrapper relative">
      <div class="basket-right-panel">
        <div class="h1 uppercase half-m">Итого:</div>

        <table class="normal-m">
          <tr>
            <td>Стоимость:</td>
            <td class="dark-gray"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
          </tr>
          <tr>
            <td>Скидка:</td>
            <td class="green">10 500 руб.</td>
          </tr>
          <tr>
            <td>Доставка:</td>
            <td>500 руб.</td>
          </tr>
          <tr>
            <td>Заказ:</td>
            <td class="price">360 000 руб.</td>
          </tr>
          <tr>
            <td>Подарки!</td>
            <td>на сумму 500 руб.</td>
          </tr>
        </table>

        <div class="text-center">
          <a href="" class="btn green-btn h33btn p12btn uppercase s19 medium">Оформить заказ</a>
        </div>
      </div>
    </div>
  </div>
</div>