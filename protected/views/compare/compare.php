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

  <div class="compare-page" id="js-compare-wrapper">
    <div class="wrapper">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>

    <div class="wrapper">
      <h1 class="compare-page__caption subcaption">
        <?php echo Yii::app()->meta->setHeader('Сравнение')?>
      </h1>
    </div>

    <div class="wrapper">

      <?php if( isset($selectedSection) ) {?>
        <div class="compare-nav">
          <ul>
          <?php foreach($this->compare->getGroups() as $group) {?>
            <?php if( $selectedSection->id == $group->id  ) {?>
              <li>
                <a class="item item--active"><?php echo $group->name.' ('.$this->compare->countAmountByGroup($group->id).')';?></a>
              </li>
            <?php } else {?>
              <?php echo $this->compare->ui->buttonChangeTab(
                $group->name.' ('.$this->compare->countAmountByGroup($group->id).')',
                $group->id,
                ['class' => 'item']
              )?>
            <?php }?>
          <?php }?>
          </ul>
        </div>

        <div class="compare-page__controls">
          <div class="compare-page__params-toggler">
            Все параметры
            <label class="js-checkbox">
              <input type="checkbox" class="js-params-toggler">
            </label>
            Различающиеся
          </div>

          <button class="compare-page__clear-button">
            <a href="<?php echo $this->createUrl('compare/clear'); ?>" class="clear-button">
              <i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'); ?></i>
              Очистить
            </a>
          </button>

          <script language="JavaScript">
            document.addEventListener('DOMContentLoaded', function() {
              $('.clear-button').on('click', function(e) {
                e.preventDefault();
                var self = this;
                alertify.confirm('Вы действительно хотите очистить "сравнение"?', function(answer) {
                  if (answer) {
                    window.location.href = $(self).attr('href');
                  }
                });
              });
            });
          </script>
        </div>


        <div class="compare-table-container">
          <div class="compare-table-scroller">
            <table class="compare-table vitrine vitrine--compare js-compare-table">
              <tr>
                <?php $this->widget('FListView', [
                  'id' => 'compare-list',
                  'itemsCssClass' => null,
                  'dataProvider' => $productsDataProvider,
                  'sorterTemplate' => '_sorting',
                  'itemView' => '_item',
                  'skin' => ['isCompare' => 1]
                ]);
                ?>
              </tr>

                <?php foreach($parametersCompare as $parameterCompare) {?>
                  <tr>
                  <?php foreach($productsDataProvider->getData() as $data) {?>
                    <?php $productParameter = $data->getParameterById($parameterCompare->id)?>
                      <td class="compare-table__param">
                        <div class="compare-table__param-label"><?php echo $parameterCompare->name?></div>
                        <div class="compare-table__param-value"><?php echo !empty($productParameter) ? $productParameter->value : '&mdash;'?></div>
                      </td>
                    <?php }?>
                  </tr>
              <?php }?>
            </table>
          </div>
          <button class="compare-table-control compare-table-control--prev js-compare-prev is-disabled"></button>
          <button class="compare-table-control compare-table-control--next js-compare-next is-disabled"></button>
        </div>

      <?php } else {?>
        <?php echo $this->textBlockRegister('Нет товаров в сравнении', 'Нет товаров для сравнения', null);?>
      <?php }?>

    </div>

  </div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('compare-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>