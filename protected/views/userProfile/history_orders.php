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