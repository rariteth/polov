<?php
/**
 * @var BPromoCodeController $this
 * @var BPromoCode $model
 * @var BActiveForm $form
 */
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->textFieldRow($model, 'code'); ?>

    <?php echo $form->textFieldRow($model, 'discount', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'max_product_discount_price', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'notice'); ?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

    <?php /*
    <tr>
      <th><label class="checkbox">Разделы</label></th>
      <td>
        <div class="checkboxes-tree">
          <div class="spoiler">
            <span class="spoiler-anchor"></span>
            <div><label><input type="checkbox" /> Велосипеды</label></div>
            <div class="spoiler-body">
              <div class="spoiler">
                <span class="spoiler-anchor"></span>
                <div><label><input type="checkbox" /> Горные</label></div>
                <div class="spoiler-body">
                  <div><label><input type="checkbox" /> Колеса 26</label></div>
                  <div><label><input type="checkbox" /> Колеса 27</label></div>
                </div>
              </div>
            </div>
          </div>
          <div><label><input type="checkbox" /> Самокаты</label></div>
          <div><label><input type="checkbox" /> Туризм</label></div>
        </div>
        <script>
          $(function() {
            $('.checkboxes-tree .spoiler-anchor').click(function() {
              $(this).closest('.spoiler').toggleClass('expanded');
            });
          });
        </script>
      </td>
    </tr>
    */?>

    <?php echo $form->checkBoxRow($model, 'disposable'); ?>

    <?php if( $this->isUpdate() ) echo $form->contentRow($model, 'used', $model->used); ?>

    <?php echo $form->relatedItemsRow($model, 'periods', array(
      'position' => array('class' => 'span1'),
      'date_from' => array('tag' => 'date', 'format' => 'dd.mm.yy 00:00:00'),
      'date_to' => array('tag' => 'date', 'format' => 'dd.mm.yy 23:59:59'),
      'name' => array('class' => 'span3', 'label' => 'Примечание'),
    )) ?>

    <?php echo $form->checkBoxRow($model, 'active'); ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>