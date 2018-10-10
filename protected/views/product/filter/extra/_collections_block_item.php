<?php
/**
 * @var ProductController $this
 * @var ProductCollection $data
 */

use \argilla\filter\components\elements\items\url\FilterElementItemUrl;

// в $data->url лежит конкретный элемент фильтра, связанный с данной коллекцией,
// для построения URL'а в формате фильтра, для кол-ва найденных элементов и т.д.
?>

<?php if ($data->url instanceof FilterElementItemUrl) {?>
    <?php $selected = $data->url->isSelected() ?>
    <?php $method = ($selected ? 'renderRemoveButton' : 'render')?>
    <div class="item<?php if($selected) {?> is-active<?php } ?>">
        <?php ob_start() ?>
            <img src="<?php echo $data->image->pre ?>" alt="<?php echo CHtml::encode($data->name) ?>" />
        <?php $data->url->$method(ob_get_clean(), [], ['class' => 'item--image']) ?>

        <div class="item--icons">
            <?php if ($data->getNovelty($data->id)) { // да-да именно так   из-за CollectionsService?>
                <i class="icon icon_new"></i>
            <?php } ?>
        </div>
     
      <?php if ($data->getDump($data->id)) {// да-да именно так   из-за CollectionsService?>
            <div class="item--avail-icon"></div>
        <?php } ?>

        <?php $data->url->$method($data->name, [], ['class' => 'item--name']) ?>

        <div class="item--amount">
            <?php echo Yii::t('app', '{n} артикул|{n} артикула|{n} артикулов', $data->url->amount) ?>
        </div>
    </div>
<?php }?>
