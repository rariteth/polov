<div class="profile-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="profile-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Здравствуйте, Сергей')?></h1>
  </div>

  <div class="profile-page--container">
    <aside class="profile-page--aside">
      <div class="profile-page--aside-group">
        <p>Сергей Глаголев</p>
        <p><a class="profile-page--aside-email">glagolev@shogo.ru</a></p>
        <p>8-920-278-66-84</p>
      </div>
      <div class="profile-page--aside-group">
        <p>Вы получаете<br> уведомления об отгрузке товара</p>
        <p>
          <label class="profile-page--aside-checkbox checkbox js-checkbox">
            <input type="checkbox" checked />
            по Email
          </label>
        </p>
        <p>
          <label class="profile-page--aside-checkbox checkbox js-checkbox">
            <input type="checkbox" />
            по телефону
          </label>
        </p>
      </div>
      <div class="profile-page--aside-controls">
        <a class="profile-page--settings-button js-overlay" href="#settings-popup">Настройки</a>
      </div>
      <div class="popup settings-popup" id="settings-popup">
        <button class="popup--close js-close-popup"></button>
        <div class="popup--caption"><span>Настройки</span></div>
        <form class="form one-column-form settings-form" action="/" method="post">
          <div class="form-row">
            <div class="form-field">
              <input type="text" class="inp" placeholder="Имя*" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input type="email" class="inp" placeholder="Email" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input type="phone" class="inp" placeholder="Телефон" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input type="password" class="inp" placeholder="Пароль" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input type="password" class="inp" placeholder="Еще раз пароль" />
            </div>
          </div>
          <div class="form-hint">
            Пароль создан. Оставьте поля пустыми, если не хотите его менять
          </div>
          <div class="form-row">
            <label class="form-label">Я хочу получать уведомления<br> о зачислении денежных средств</label>
            <div class="form-field">
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="settings-notifications" checked />
                  по email и sms
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="settings-notifications" />
                  по email
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="settings-notifications" />
                  по sms
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="settings-notifications" />
                  отказаться от всех видов уведомлений
                </label>
              </div>
            </div>
          </div>
          <div class="form-submit">
            <button class="submit-button">Сохранить</button>
          </div>
        </form>
      </div>
    </aside>

    <div class="wrapper">
      <div class="profile-page--content">
        <div class="profile-page--subcaption">Всего заказов – 1</div>

        <?php /*
        <div class="profile-page--sorting">
          <div class="profile-page--sorting-group">
            <div class="profile-page--sorting-label">Сортировать:</div>
            <label class="item profile-page--sorting-radio js-radio">
              <input type="radio" name="sorting-column" checked />по дате
            </label>
            <label class="item profile-page--sorting-radio js-radio">
              <input type="radio" name="sorting-column" />по статусу заказа
            </label>
            <div class="item item_select">
              по статусу оплаты
              <select>
                <option>Оплаченные</option>
                <option>Не оплаченные</option>
              </select>
            </div>
          </div>
          <div class="profile-page--sorting-group">
            <div class="profile-page--sorting-label">Не отображать заказы:</div>
            <label class="item profile-page--sorting-checkbox checkbox js-checkbox">
              <input type="checkbox" />
              Закрытые
            </label>
            <label class="item profile-page--sorting-checkbox checkbox js-checkbox">
              <input type="checkbox" />
              Отгруженные
            </label>
          </div>
        </div>
        */ ?>

        <table class="order-history-table">
          <tr>
            <th>Статус заказа</th>
            <th>Номер заказа</th>
            <th>Дата</th>
            <th>ФИО клиента</th>
            <th>Сумма</th>
            <th>Статус оплаты</th>
            <th>Менеджер по заказу</th>
          </tr>
          <tr>
            <td data-caption="Статус заказа">В работе</td>
            <td><a class="order-history-table--number" href="">№0348</a></td>
            <td data-caption="Дата">30.01.2018</td>
            <td data-caption="ФИО клиента">Сергей Глаголев</td>
            <td data-caption="Сумма" class="nowrap">211 560 <span class="currency">₽</span></td>
            <td data-caption="Статус оплаты">Ожидаем оплату с 30-31 января</td>
            <td data-caption="Менеджер по заказу">Сергей Грехов</td>
          </tr>
          <tr>
            <td data-caption="Статус заказа">В работе</td>
            <td><a class="order-history-table--number" href="">№0348</a></td>
            <td data-caption="Дата">30.01.2018</td>
            <td data-caption="ФИО клиента">Сергей Глаголев</td>
            <td data-caption="Сумма" class="nowrap">211 560 <span class="currency">₽</span></td>
            <td data-caption="Статус оплаты">Ожидаем оплату с 30-31 января</td>
            <td data-caption="Менеджер по заказу">Сергей Грехов</td>
          </tr>
        </table>

        <div class="text-center">
          <div class="profile-page--attention-block">
            Для отображения детальной информации по заказу, нажмите на "Номер заказа"
          </div>
        </div>

        <div class="profile-page--parking-teaser">
          <p>
            Для посетителей Московского шоурума есть свободная парковка. Позвоните - мы Вас встретим!
          </p>
          <a href="tel:88005556434" class="profile-page--parking-teaser-phone">8-800-555-64-34</a>
        </div>
      </div>
    </div>
  </div>
</div>
