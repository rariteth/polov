<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="info-page__caption caption">
      <?php echo Yii::app()->meta->setHeader('Наши услуги')?>
    </h1>

    <?php echo $model->content?>

    <?php if( $services = $model->getChildren() ) {?>
    <div class="services-list services-list--full">
      <?php foreach($services as $service) {?>
        <div class="item">
          <?php if( $service->getImage() && !empty($service->getImage()->name) ) {?>
            <div class="item__icon">
              <?php echo svg($service->getImage());// file_get_contents(dirname(__DIR__, 3) . '/i/service-1.svg'); ?>
            </div>
          <?php }?>
          <div class="item__content">
            <div class="item__caption"><?php echo $service->name;?></div>
            <div class="item__footer">
              <a class="item__order-button js-scroll-to js-select-service" data-event="click" data-event-name="clickService<?php echo $service->id;?>" data-service="<?php echo $service->id;?>" href="#service-order">Заказать</a>
              <?php if( !empty($service->notice) ) {?>
                <button class="item__more-button js-toggle-service-details">Подробнее <i class="icon"></i></button>
              <?php }?>
            </div>
          </div>
        </div>
        <?php if( !empty($service->notice) ) {?>
          <div class="item-details">
            <div class="text-container">
              <?php echo $service->notice;?>
            </div>
          </div>
          <?php }?>
      <?php }?>
    </div>
    <?php }?>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        $('.js-toggle-service-details').click(function() {
          $(this).closest('.item').toggleClass('is-expanded');
        });
      });
    </script>

    <p>&nbsp;</p>
    <p>&nbsp;</p>

    <?php $this->renderPartial('_form_services', $_data_);?>

  </div>
  <div class="wrapper">
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
