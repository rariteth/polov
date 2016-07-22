<?php
/* @var $this TreeRegionController */
/* @var $dataProvider CActiveDataProvider */
/* @var $model Tree */
/* @var $modelData TreeData */
?>

<aside id="sidebar" class="span4">
    <table class="table table-striped table-bordered">
        <thead><tr><th>Структура</th></tr></thead>
        <tbody>
        <tr>
            <td>
            <?php
              $this->widget('CTreeView', array('options'     => array('persist'   => 'cookie',
                                                                      'collapsed' => true,
                                                                      'animated'  => 'fast'),

                                               'htmlOptions' => array('id'    => 'tree_Regions',
                                                                      'class' => 'filetree'),

                                               'data' =>$model->createTree($modelData->getVisibleItems())));
            ?>
            </td>
        </tr>
        </tbody>
    </table>

  <?php $this->widget('TreeviewActionsWidget', array('model' => $model));?>

</aside>

<section id="content" class="offset4">
  <?php echo $this->renderPartial('_form', array('model' => $model, 'modelData' => $modelData, 'path' => $path)); ?>
</section>

