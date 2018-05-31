<div class="profile-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="profile-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Здравствуйте, Сергей')?></h1>
  </div>

  <div class="profile-page--container">
    <div class="wrapper">
      <div class="profile-page--content">
        <div class="profile-page--subcaption">Всего заказов – 1</div>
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
            <td>В работе</td>
            <td><a class="order-history-table--number" href="">№0348</a></td>
            <td>30.01.2018</td>
            <td>Сергей Глаголев</td>
            <td class="nowrap">211 560 <span class="currency">₽</span></td>
            <td>Ожидаем оплату с 30-31 января</td>
            <td>Сергей Грехов</td>
          </tr>
          <tr>
            <td>В работе</td>
            <td><a class="order-history-table--number" href="">№0348</a></td>
            <td>30.01.2018</td>
            <td>Сергей Глаголев</td>
            <td class="nowrap">211 560 <span class="currency">₽</span></td>
            <td>Ожидаем оплату с 30-31 января</td>
            <td>Сергей Грехов</td>
          </tr>
        </table>

        <div class="profile-page--parking-teaser">
          <p>
            Для посетителей Московского шоурума есть свободная парковка. Позвоните - мы Вас встретим!
          </p>
          <a href="tel:88005556434" class="profile-page--parking-teaser-phone">8-800-555-64-34</a>
        </div>
      </div>
    </div>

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
        <a class="profile-page--settings-button" href="">Настройки</a>
      </div>
    </aside>
  </div>
</div>
