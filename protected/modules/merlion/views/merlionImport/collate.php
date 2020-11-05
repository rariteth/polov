<?php
  /**
  * @var BController $this
  * @var ArrayObject[] $selectedElementsList
  * @var ArrayObject[] $structureTree
  * @var array $oldSelectedCollate
  */
  Yii::app()->breadcrumbs->show();
?>
<?php
$form = $this->beginWidget('BActiveForm', array('id' => 'merlionCatalog', 'action' => $url));
?>

<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <tr>
      <th>Merlion</th>
      <td>Mnogotelefonov</td>
    </tr>
    <?php foreach($selectedElementsList as $key => $item) {?>
      <tr>
        <th><?php echo $item['text'];?></th>
        <td><?php $this->renderPartial('_structure_depending', [
            'structureTree' => $structureTree,
            'index' => $key,
            'selected' => Arr::get($oldSelectedCollate, $key)
          ])?></td>
      </tr>
    <?php }?>
    </tbody>
  </table>

  <div class="pull-right">
    <?php $this->widget('BButton', array(
      'label' => 'Начать импорт',
      'buttonType' => BButton::BUTTON_SUBMIT,
      'url' => $this->createUrl('import'),
      'popupDepended' => true,
    )); ?>

  </div>
<?php $this->endWidget(); ?>

<?php


/*  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
      array('name' => 'sync_id'),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'name_site'),
      array('name' => 'address'),
      array('class' => 'JToggleColumn', 'name' => 'show_for_user', 'value' => '$data->show_for_user ? "Да" : "Нет"', 'filter' => [0 => "Нет", 1 => 'Да']),
      array('class' => 'JToggleColumn', 'name' => 'pickpoint', 'value' => '$data->pickpoint ? "Да" : "Нет"', 'filter' => [0 => "Нет", 1 => 'Да']),
      array('class' => 'BButtonColumn'),
    ),
  ))*/;
