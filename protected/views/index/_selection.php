<?php
/**
 * @var IndexController $this
 * @var Filter $selection
 * @var FActiveDataProvider $dataProvider
 * @var Product $product
 * @var array $_data_
 */
?>
<?php if( isset($selection) ) { ?>
<section class="selection homepage-selection">

  <div class="wrapper">

    <?php $this->renderPartial('_popular_product', $_data_);?>

    <div class="selection--inner" id="js-selection-block">
      <div class="selection--caption h1 thin">
        Быстрый <span class="bb">подбор</span> вина
      </div>
      <div class="selection--text">
        <?php echo $this->textBlockRegister('Текст в блоке подбора', 'В нашем ассортименте более 60 000 наименований. Все товары разделены по различным характеристикам для того, чтобы&nbsp;Вы быстро могли найти то, что Вас интересует.');?>
      </div>
      <?php echo $selection->render->begin(null, null, null, 'selection_product_list', ['class' => 'selection--form']) ?>

      <?php $selection->render->setSubmitType(FilterRender::LIST_VIEW_SUBMIT_TYPE)?>

        <?php /*
        <div class="selection-form--row double-row">
        */ ?>
        <div class="selection-form--row">
          <?php /*
          <div class="selection-form--group">
            <div class="selection-form--label">Вид напитка</div>
            <div class="selection-form--field">
              <div class="select-container">
                <select>
                  <option>Вино</option>
                  <option>Водка</option>
                </select>
              </div>
            </div>
          </div>
          */?>

          <?php if( $element = $selection->getElementByKey('type_id') ) {?>
            <div class="selection-form--group color-group">
              <div class="selection-form--label">Цвет</div>
              <div class="selection-form--field js-colors-group">

                <?php foreach($element->getItems() as $item) {?>
                  <?php $colorClass = WineHelper::getColorClass($item->id)?>
                  <?php $labelClass = $item->isSelected() ? 'wine-color js-checkbox js-wine-checkbox is-checked' : 'wine-color js-checkbox js-wine-checkbox'?>
                  <?php $labelClass .= ' '.$colorClass?>
                  <?php echo $item->render('{beginLabel}{input}{endLabel}', [], ['class' => $labelClass, 'data-color' => CHtml::encode($item->label)]);?>
                <?php }?>
                <div class="wine-color-text js-color-text"></div>
              </div>
            </div>
          <?php }?>
        </div>

        <?php foreach($selection->getElements(true, ['type_id']) as $element) {?>
          <div class="selection-form--row">
            <div class="selection-form--label"><?php echo $element->label;?></div>
            <div class="selection-form--field">
              <div class="not-small-mobile">
                <?php foreach($element->getItems() as $item) { ?>
                  <?php $labelClass = $item->isSelected() ? 'selection-check-item js-checkbox is-checked' : 'selection-check-item js-checkbox'?>
                  <?php echo $item->render('{beginLabel}{labelTitle}{input}{endLabel}', [], ['class' => $labelClass]);?>
                <?php }?>
              </div>

              <div class="select-container only-small-mobile">
                <?php echo $element->getRender()->mobile()->dropdown();?>
              </div>

            </div>
          </div>
        <?php }?>

        <div class="selection-form--submit">
          <button type="button" class="select-btn" id="js-show-result">Подобрать</button>
          <a href="<?php echo $this->getResultSearchUrl($dataProvider, $selection);?>#filters" class="selection-form--more">Больше фильтров</a>
        </div>
      <?php echo $selection->render->end()?>
    </div>
  </div>
</section>

<section class="selection-results" id="js-result-block" style="display: none">
  <div class="wrapper wide no-overflow">
    <div class="h1 bb text-center m60">Результаты подбора</div>
    <?php $this->widget('FListView', [
      'id' => 'selection_product_list',
      'itemsCssClass' => 'vitrine tile-view',
      'dataProvider' => $dataProvider,
      'itemView' => '/product/_product_block',
      'template' => '{items}',
      'ajaxUpdate' => 'js-selection-block,url-block',
      'ajaxVar' => null,
      'enableHistory' => true,
      'ajaxType' => 'POST',
    ]);
    ?>

    <div class="text-center" id="url-block">
      <a href="<?php echo $this->getResultSearchUrl($dataProvider, $selection);?>" class="btn h50btn p15btn beige-bordered-btn s18 light">Посмотреть все</a>
    </div>
  </div>
</section>

  <script language="JavaScript">
    document.addEventListener('DOMContentLoaded', function() {
      $('body').on('click', '#js-show-result', function(e){
        e.preventDefault();
        var $results = $('#js-result-block'),
            offset = IS_DESKTOP_WIDTH() ? -30 : -(HEADER_HEIGHT + 30);
        $results.show();
        $WINDOW.scrollTo( $results, {duration:200, offset: offset} );
      });
    });
  </script>
<?php }?>