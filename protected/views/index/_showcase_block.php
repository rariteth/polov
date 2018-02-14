<?php if( $this->getShowCase()->isNotEmpty() ) {?>
  <div class="m40"></div>
  <div class="wrapper text-center">
    <div class="h1 thin m15"><span class="bb">Подборки</span></div>
  </div>

  <div class="vitrine-tabs no-overflow">
    <?php $this->widget('FListView', array(
      'id' => 'showcase-list-1',
      'itemsCssClass' => 'vitrine tile-view',
      'dataProvider' => $this->getShowCase()['Лидеры продаж']->getRandomDataProvider(),
      'itemView' => '/product/_product_block',
      'listName' => 'Хиты продаж'
    ));?>
  </div>

  <?php /* $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); */ ?>
<?php }?>