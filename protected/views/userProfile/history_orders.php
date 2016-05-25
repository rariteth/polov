<?php
/**
 * @var FForm $form
 * @var UserController $this
 * @var array $_data_
 * @var FActiveDataProvider $orderDataProvider
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
</div>
<div class="light-gray-body profile-section">
  <div class="wrapper level-1-paddings group">
    <?php $this->renderPartial('_menu', $_data_) ?>

    <section class="main-section profile-page double-m">
      <div class="orders-history">
        <?php $this->widget('FListView', array(
          'template' => '{items}{pager}',
          'dataProvider' => $orderDataProvider,
          'itemView' => '_orders_block',
          'emptyText' => 'Нет заказов.',
          'pagerCssClass' => 'pager text-center',
          'pager' => array(
            'class' => 'FLinkPager',
            'maxButtonCount' => 6,
          )
        ));?>
      </div>
    </section>
  </div>
</div>