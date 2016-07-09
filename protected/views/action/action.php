<?php
/**
 * @var FController $this
 * @var Action $model
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="group double-m">
    <aside class="right-aside actions-aside">

      <?php echo $model->notice?>

      <div class="text-center">
        <a href="<?php echo $this->createUrl('action/index')?>" class="btn black-contour-btn thick-border h31btn p15btn s14 uppercase light">Все акции</a>
      </div>
    </aside>

    <section class="main-section">

      <div class="action-header extended-m">
        <?php if( $interval = $model->getTimerInterval() ) { ?>
        <div class="action-timer-block">
          <div class="s20 uppercase light text-center normal-m">До окончания акции осталось</div>

          <div class="action-timer js-action-timer">
            <div class="action-timer--val"><span class="days"><?php echo $interval->format('%d')?></span><span class="units"><?php echo Utils::plural($interval->format('%d'), 'день,дня,дней')?></span></div>
            <div class="action-timer--divider">:</div>
            <div class="action-timer--val"><span class="hours"><?php echo $interval->format('%h')?></span><span class="units"><?php echo Utils::plural($interval->format('%h'), 'час,часа,часов')?></span></div>
            <div class="action-timer--divider">:</div>
            <div class="action-timer--val"><span class="minutes"><?php echo $interval->format('%i')?></span><span class="units">мин</span></div>
            <div class="action-timer--divider">:</div>
            <div class="action-timer--val"><span class="seconds"><?php echo $interval->format('%s')?></span><span class="units">сек</span></div>
          </div>
        </div>
        <?php } ?>

        <?php if( !empty($model->img) ) { ?>
          <div class="action-image">
            <img src="<?php echo $model->image?>" alt="" />
          </div>
        <?php } ?>
      </div>

      <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
      <?php echo $model->content?>

    </section>
  </div>
</div>

<?php if( $model->getDataProvider()->totalItemCount > 0 ) { ?>
  <div class="wrapper level-1-paddings">
    <div class="h1 uppercase half-m">Товары, участвующие в акции</div>
  </div>

  <div class="light-gray-body">
    <div class="wrapper level-1-paddings">
      <?php $this->widget('FListView', array(
        'itemsCssClass' => 'vitrine',
        'dataProvider' => $model->getDataProvider(),
        'itemView' => '/product/_product_block',
        'columnsCount' => 5,
        'productDummy' => '<div class="product product-dummy"></div>'
      ));?>
    </div>
  </div>
<?php } ?>