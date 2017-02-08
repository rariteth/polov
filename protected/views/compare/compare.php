<?php
/**
 * @var CompareController $this
 * @var ProductParameterName[] $parametersCompare
 * @var ProductSection|FCollectionElement $group
 * @var FActiveDataProvider $productsDataProvider
 * @var ProductSection|FCollectionElement $selectedSection
 */
?>

<?php $this->compare->ui->ajaxUpdate('js-compare-wrapper')?>

<?php $this->compare->ui->addAfterAjaxScript(new CJavaScriptExpression("
    if( action == 'remove' && $('.remove-compare').length > 0 ) {
      initCompare();
    }
  "))?>

<div id="js-compare-wrapper">
  <div class="wrapper level-1-paddings">
    <div class="normal-m">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>
    <h1 class="h1 extended-m"><?php echo Yii::app()->meta->setHeader('Сравнение товаров')?></h1>
  </div>

  <div class="compare extended-m js-compare">
    <?php if( isset($selectedSection) ) {?>
    <div class="compare-tabs">
      <?php if( count($this->compare->getGroups()) > 1 ) { ?>
      <span class="compare-tabs-caption">Что сравниваем?</span>
      <ul>
        <?php foreach($this->compare->getGroups() as $group) {?>
          <?php echo $this->compare->ui->buttonChangeTab(
            $group->name.' <span class="counter">'.$this->compare->countAmountByGroup($group->id).'</span>',
            $group->id,
            array('class' => $selectedSection->id == $group->id ? 'active' : '')
          )?>
        <?php } ?>
      </ul>
      <?php } ?>
    </div>
    <?php } else { ?>
      <div class="text-container infopage-text-container extended-m wrapper level-1-paddings">
        <?php echo $this->textBlockRegister('Нет товаров в сравнении', 'Нет товаров для сравнения', null);?>
      </div>
    <?php } ?>

    <?php if( isset($selectedSection) ) {?>
    <div class="compare-header">
      <div class="wrapper">
        <div class="group">
          <div class="compare-table params-half">
            <table>
              <tr>
                <th colspan="2">
                  <div class="text-left fl">
                    <?php /*
                    <div class="text-center m20">
                      <a href="" class="btn dark-gray-btn s14 medium p20btn h33btn">Удалить все</a>
                    </div>
                      */?>
                    <div class="s14 bb half-m">Характеристики сравнения:</div>
                    <span class="toggle-compare-params active js-compare-params-all">Все</span>
                    <span class="toggle-compare-params js-compare-params-different">Различающиеся</span>
                  </div>
                </th>
              </tr>
            </table>
          </div>

          <div class="compare-table values-half">
            <?php $this->widget('FListView', array(
              'itemsCssClass' => 'vitrine compare',
              'dataProvider' => $productsDataProvider,
              'itemView' => '/product/_product_block_compare',
              'skin' => array('collection' => $this->compare),
            ))?>
          </div>
        </div>
      </div>
    </div>
    <div class="compare-header-placeholder"></div>

    <div class="wrapper compare-body">
      <div class="compare-table">
        <table>
          <?php foreach($parametersCompare as $parameterCompare) { ?>
            <tr>
              <td class="compare-table-icon">
                <?php if( ($file = 'f/images/param-icon-'.$parameterCompare->id.'.png') && file_exists($file) ) { ?>
                <img src="<?php echo $file?>" alt="" />
                <?php } ?>
              </td>
              <td class="compare-table-caption">
                <?php echo $parameterCompare->name?>
                <?php if( !empty($parameterCompare->notice) ) { ?>
                  <span class="question-tooltip css-tooltip tooltip-inside data-tooltip">
                    <span class="tooltip" data-tooltip="<?php echo CHtml::encode($parameterCompare->notice)?>"></span>
                  </span>
                <?php } ?>
              </td>

              <?php foreach($productsDataProvider->getData() as $product) {?>
                <?php foreach($product->parameters as $productParameter) {?>
                  <?php if( $parameterCompare->id !== $productParameter->id ) continue;?>
                  <td><?php echo isset($productParameter) && !empty($productParameter->value) ? $productParameter->value : ''?></td>
                <?php } ?>
              <?php } ?>

              <td class="dummy"></td>
              <td class="dummy"></td>
              <td class="dummy"></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    </div>
    <?php } ?>
  </div>
</div>