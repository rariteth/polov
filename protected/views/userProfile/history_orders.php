<?php
/**
 * @var FForm $form
 * @var UserController $this
 * @var array $_data_
 * @var FActiveDataProvider $orderDataProvider
 */
?>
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
    </section>

    <?php /*
    <aside class="profile-aside">
      <div class="profile-bonuses">
        <div class="profile-bonuses--icon"></div>
        <div class="profile-bonuses--caption">Общее количество бонусных баллов</div>
        <div class="profile-bonuses--text">
          Вы можете оплатить бонусами<br>
          от 20 до 40 % покупки
        </div>
        <div class="profile-bonuses--value">660</div>
        <a href="" class="profile-bonuses--link">Подробнее</a>
      </div>

      <ul class="profile-bonuses-hint">
        <li class="bonus-icon">Оставьте отзыв на продукт из нашего каталога и получите <span class="medium">100 бонусов</span></li>
        <li><span class="medium">Получите с каждой покупки 10% в виде бонусов</span></li>
        <li>Воспользуйтесь срочной поставкой и получите <span class="medium">300 бонусов на следующую покупку</span></li>
      </ul>
    </aside>
    */ ?>
  </div>
</div>