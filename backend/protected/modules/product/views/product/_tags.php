<?php
/**
 * @var BProductController $this
 * @var BProduct $model
 */
?>

<?php echo $form->contentRow($model, 'Теги', $form->widget('backend.modules.tag.components.BTagWidget', array('itemId' => $model->id, 'group' => 'product', 'id' => 'tag-widget'), true));?>