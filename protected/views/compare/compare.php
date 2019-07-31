<?php
/**
 * @var CompareController $this
 * @var ProductParameterName[] $parametersCompare
 * @var ProductPartition|\argilla\collection\base\FCollectionElement $group
 * @var FActiveDataProvider $productsDataProvider
 * @var ProductPartition|\argilla\collection\base\FCollectionElement $selectedSection
 */
?>
<?php $this->compare->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if( action == 'remove' && $('.remove-compare').length > 0 ) {
    $(window).trigger('compareInit');
  }
"))?>

<?php $this->compare->ui->ajaxUpdate('js-compare-wrapper')?>
  <div class="compare-page">
    <div class="wrapper" id="js-compare-wrapper">
      <?php $this->renderPartial('/_breadcrumbs');?>

      <div class="caption">
        <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Сравнение товаров')?></h1>
      </div>

      <?php if( isset($selectedSection) ) {?>
        <div class="compare__tabs">
          <?php foreach($this->compare->getGroups() as $group) {?>
             <?php if( $selectedSection->id == $group->id  ) {?>
               <span class="item is-active"><?php echo $group->name.' ('.$this->compare->countAmountByGroup($group->id).')';?></span>
             <?php } else {?>
               <?php echo $this->compare->ui->buttonChangeTab(
                 $group->name.' ('.$this->compare->countAmountByGroup($group->id).')',
                 $group->id,
                 ['class' => 'item']
               )?>
              <?php }?>
          <?php }?>
          <?php /*
          <button class="item item--toggle-more">Ещё 20</button>
          */?>
        </div>

        <div class="vitrine-slider-wrapper compare-slider-wrapper">
          <?php
          $this->widget('FListView', array(
            'itemsCssClass' => 'compare-list vitrine vitrine--fullwidth js-compare-slider',
            'dataProvider' => $productsDataProvider,
            'itemView' => '/compare/_item',
            'skin' => $parametersCompare
          ));
          ?>
        </div>
      <?php } else {?>
        <?php echo $this->textBlockRegister('Нет товаров в сравнении', 'Нет товаров для сравнения', null);?>
      <?php }?>

    </div>
  </div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('vitrine-critical.css')?>
<?php Yii::app()->css->head('compare-critical.css')?>