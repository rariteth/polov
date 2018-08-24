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
    <div class="item" <?php if($data->url->isSelected()) {?>style="background-color: red"<?php } ?>>
        <?php ob_start() ?>
            <img src="<?php echo $data->image ?>" alt="<?php echo CHtml::encode($data->name) ?>" />
        <?php $data->url->render(ob_get_clean(), [], ['class' => 'item--image']) ?>

        <?php $data->url->render($data->name, [], ['class' => 'item--name']) ?>

        <div class="item--amount">
            <?php echo Yii::t('app', '{n} артикул|{n} артикула|{n} артикулов', $data->url->amount) ?>
        </div>
    </div>
<?php }?>