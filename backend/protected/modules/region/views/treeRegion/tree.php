<?php
/**
 * @var $this TreeRegionController
 * @var $dataProvider CActiveDataProvider
 * @var TreeData $modelDataTree
 * @var string $path
 */
?>
<aside id="sidebar" class="span4">
  <table class="table table-striped table-bordered">
    <thead><tr><th>Структура</th></tr></thead>
    <tbody>
      <tr>
        <td>
          <?php
          $this->widget('CTreeView', array(
            'options'=> array(
              'persist' => 'cookie',
              'collapsed' => true,
              'animated' => 'fast'
            ),
            'htmlOptions' => array(
              'id' => 'tree_Regions',
              'class' => 'filetree'
            ),
            'data' => $modelDataTree->createTree()
          ));
          ?>
        </td>
      </tr>
    </tbody>
  </table>
  <?php $this->widget('TreeviewActionsWidget', array('model' => $modelDataTree));?>
</aside>

<section id="content" class="offset4">
  <?php echo $this->renderPartial('_form', array(
          'modelDataTree' => $modelDataTree,
          'path'          => $path)); ?>
</section>

