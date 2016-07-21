<?php
/**
 * @var FController $this
 * @var Action $model
 * @var Action[] $actions
 * @var FActiveDataProvider $dataProvider
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="group double-m">
    <section class="main-section actions-section">
      <div class="action-header extended-m">
        <?php if( !empty($model->img) ) { ?>
          <div class="action-image">
            <img src="<?php echo $model->image?>" alt="" />
          </div>
        <?php } ?>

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
      </div>

      <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
      <div class="text-container infopage-text-container extended-m">
        <?php echo $model->content?>
      </div>
    </section>

    <aside class="right-aside actions-aside">
      <?php foreach($actions as $action) { ?>
      <div class="action-announce">
        <div class="half-m">
          <a href="<?php echo $this->createUrl('action/one', array('url' => $action->url))?>">
            <img src="<?php echo $action->image?>" alt="" />
          </a>
        </div>
        <?php if( $action->timer_until > 0 ) { ?>
        <div class="half-m dark-gray">до <?php echo Yii::app()->format->formatDate($action->timer_until)?></div>
        <?php } ?>
        <div class="text-container"><?php echo $action->notice?></div>
      </div>
      <?php } ?>
      <div class="text-center">
        <a href="<?php echo $this->createUrl('action/partition', array('partition' => $model->partition->url))?>" class="btn black-contour-btn thick-border h31btn p15btn s14 uppercase light">Все акции</a>
      </div>
    </aside>
  </div>
</div>

<?php if( $dataProvider->totalItemCount > 0 ) { ?>
  <div class="wrapper level-1-paddings">
    <div class="h1 uppercase half-m">Товары, участвующие в акции</div>
  </div>

  <div class="light-gray-body">
    <div class="wrapper level-1-paddings">
      <?php $this->widget('FListView', array(
        'itemsCssClass' => 'vitrine',
        'dataProvider' => $dataProvider,
        'itemView' => '/product/_product_block',
        'columnsCount' => 5,
        'productDummy' => '<div class="product product-dummy"></div>'
      ));?>
    </div>

    <?php if( $dataProvider->totalItemCount > Action::PRODUCTS_LIMIT ) { ?>
    <div class="wrapper level-1-paddings text-center">
      <a href="<?php echo $this->createUrl('product/action', array('partition' => $model->partition->url, 'action' => $model->url))?>" class="btn black-contour-btn thick-border h31btn p15btn s14 uppercase m10">Посмотреть все</a>
    </div>
    <?php } ?>
  </div>
<?php } ?>