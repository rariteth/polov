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

  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>

  <div class="group m30">
    <section class="profile-page">
      <?php $this->renderPartial('_menu', $_data_)?>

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