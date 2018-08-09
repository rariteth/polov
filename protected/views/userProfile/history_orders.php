<?php
/**
 * @var FForm $userForm
 * @var UserProfileController $this
 * @var array $_data_
 * @var FActiveDataProvider $orderDataProvider
 *
 * @var FWebUser $user
 */

$user = Yii::app()->user;
?>

  <div class="profile-page">
    <div class="wrapper">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>

    <div class="profile-page--caption">
      <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Здравствуйте, ' . $user->getName())?></h1>
    </div>

    <div class="profile-page--container">
      <aside class="profile-page--aside">
        <div class="profile-page--aside-group">
          <p><?php echo $user->getName() ?></p>
          <p><a class="profile-page--aside-email"><?php echo $user->getEmail() ?></a></p>
          <p><?php echo $user->profile->phone ?></p>
        </div>

        <div class="profile-page--aside-group">
          <?php if ($user->profile->payment_notification_type) {?>
            <p>Вы получаете<br> уведомления о зачислении денежных средств</p>
            <p>
              <label class="profile-page--aside-checkbox checkbox js-checkbox">
                <input type="checkbox" checked />
                <?php echo $user->profile->paymentNotificationName ?>
              </label>
            </p>
          <?php } else { ?>
            <p>Вы не получаете<br> уведомления о зачислении денежных средств</p>
          <?php } ?>
        </div>

        <div class="profile-page--aside-group">
          <?php if ($user->profile->delivery_notification_type) {?>
          <p>Вы получаете<br> уведомления об отгрузке товара</p>
          <p>
            <label class="profile-page--aside-checkbox checkbox js-checkbox">
              <input type="checkbox" checked />
              <?php echo $user->profile->deliveryNotificationName ?>
            </label>
          </p>
          <?php } else { ?>
            <p>Вы не получаете<br> уведомления об отгрузке товара</p>
          <?php } ?>
        </div>

        <?php /*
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
        */ ?>
        <div class="profile-page--aside-controls">
          <a class="profile-page--settings-button js-overlay" href="#settings-popup">Настройки</a>
        </div>
        <div class="popup settings-popup" id="settings-popup">
          <button class="popup--close js-close-popup"></button>
          <div class="popup--caption"><span>Настройки</span></div>
          <?php echo $userForm->render();?>

          <?php /*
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
          */ ?>
        </div>
      </aside>

      <div class="wrapper">
        <div class="profile-page--content">
          <?php if ($orderDataProvider->totalItemCount > 0) {?>

            <div class="profile-page--subcaption">Всего заказов – <?php echo (int) $orderDataProvider->totalItemCount; ?></div>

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

              <?php $this->widget('FListView', array(
                'template' => '{items}',
                'dataProvider' => $orderDataProvider,
                'itemView' => '_orders_block',
                'emptyText' => 'Нет заказов.',
                /*
                'pagerCssClass' => 'pager',
                'pager' => array(
                  'class' => 'FLinkPager',
                  'maxButtonCount' => 6,
                )
                */
              ));?>

              <?php /*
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
              */ ?>
            </table>

            <div class="text-center">
              <div class="profile-page--attention-block">
                Для отображения детальной информации по заказу, нажмите на "Номер заказа"
              </div>
            </div>

          <?php } else { ?>
            <div class="empty text-center m20">Нет заказов.</div>
          <?php } ?>




          <?php
          $replace = [
            '{phone_link}' => ViewHelper::phone()->renderPhone(['class' => 'profile-page--parking-teaser-phone'], true)
          ];
          echo $this->textBlockRegister('Профиль пользователя - Список заказов - Парковка', "
            <div class=\"profile-page--parking-teaser\">
              <p>
                Для посетителей Московского шоурума есть свободная парковка. Позвоните - мы Вас встретим!
              </p>
              {phone_link}
            </div>
          ", null, $replace);?>
        </div>
      </div>
    </div>
  </div>


<?php /*
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <div class="group">
    <section class="profile-page">
      <div class="profile-header">
        <h1 class="h1 light m15"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
        <?php $this->renderPartial('_menu', $_data_)?>
      </div>
    </section>
  </div>

  <div class="group m30">
    <section class="profile-page">
      <div class="h3 bb uppercase m15">История заказов</div>
      <?php if( $orderDataProvider->totalItemCount > 0 ) {?>
        <table class="orders-table">
          <tr class="orders-table--header">
            <th>Дата</th>
            <th>Номер заказа</th>
            <th>Сумма заказа, руб.</th>
            <th></th>
          </tr>

          <?php $this->widget('FListView', array(
            'template' => '{items}',
            'dataProvider' => $orderDataProvider,
            'itemView' => '_orders_block',
            'emptyText' => 'Нет заказов.',
            'pagerCssClass' => 'pager',
            'pager' => array(
              'class' => 'FLinkPager',
              'maxButtonCount' => 6,
            )
          ));?>
        </table>
      <?php } else {?>
        Нет заказов.
      <?php }?>
    </section>


    <?php $this->renderPartial('_score_block', $_data_)?>

  </div>
</div>
 */?>