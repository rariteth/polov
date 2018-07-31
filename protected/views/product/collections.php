<?php
/**
 * @var FController $this
 * @var array $_data_
 * @var CollectionsService $service
 */
?>

<?php $timeStart = microtime(true); ?>

<div class="catalogue-page">

  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="catalogue-page--caption">
    <h1 class="h1 uppercase"><?php echo Yii::app()->meta->setHeader('Все коллекции обоев')?></h1>
  </div>

  <div class="catalogue-page--content">
    <div class="wrapper">
      <button class="only-small-mobile show-mobile-collections-sorting js-toggle-mobile-collections-sorting"></button>

      <div class="catalogue-page--sorting catalogue-page--sorting_wide" id="collections-sorting">
        <button class="collections-sorting-close only-small-mobile js-toggle-mobile-collections-sorting"></button>

        <div class="catalogue-page--alphabet-filter js-collections-alphabet-filter"></div>

        <div class="group">
          <span class="select-container">

            <select id="<?php echo $this->getId()?>_dump_selector">
              <?php foreach ($service->getFilterDumpList() as $item) {?>
                <option <?php if ($item['selected']) echo 'selected'?> value="<?php echo $item['value'] ?>"><?php echo $item['label'] ?></option>
              <?php } ?>
            </select>
            <?php Yii::app()->clientScript->registerScript( $this->getId() . '_dump_selector', "
            $(document).on('change', '#{$this->getId()}_dump_selector', function(e){
              window.location = $(this).val();
            });
            ");?>
          </span>
          <span class="select-container">
            <select id="<?php echo $this->getId()?>_country_selector">
              <?php foreach ($service->getFilterCountryList() as $item) { ?>
                <option <?php if ($item['selected']) echo 'selected'?> value="<?php echo $item['value'] ?>"><?php echo $item['label'] ?></option>
              <?php } ?>
            </select>
            <?php Yii::app()->clientScript->registerScript( $this->getId() . '_country_selector', "
            $(document).on('change', '#{$this->getId()}_country_selector', function(e){
              window.location = $(this).val();
            });
            ");?>
          </span>
        </div>
      </div>

      <?php foreach ($service as $categoryId => $category) {?>
      <div class="collections collections_static">
        <div class="collections--header">
          <div class="collections--caption"><?php echo $category['name'] ?></div>
          <div class="collections--country"><?php echo $category['country']['name'] ?></div>
        </div>
        <div class="collections--body">
          <div class="collections--list">
            <?php foreach ($category['items'] as $collectionId => $collection) {?>
              <div class="item">
                <a class="item--image" href="<?php echo $collection['url'] ?>">
                  <img src="<?php echo $collection['image'] ?>" alt="<?php echo CHtml::encode($collection['name']) ?>" />
                </a>
                <a class="item--name" href="<?php echo $collection['url'] ?>"><?php echo $collection['name'] ?></a>
                <div class="item--amount"><?php echo $collection['count'] ?> <?php echo Yii::t('app', 'артикул|артикула|артикулов', $collection['count']) ?></div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
      <?php } ?>

    </div>
    <div>Сборка шаблона: <?php echo microtime(true) - $timeStart; ?></div>
    <div>Инициализация сервиса: <?php echo $service->timeEnd - $service->timeStart ?>, из кэша <?php echo $service->isFromCache ? 'да' : 'нет' ?></div>
  </div>


</div>