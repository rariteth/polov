<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var CActiveRecord $form
 * @var FormPartner $model
 */
?>

<div id="form-partner">

  <div class="form-partner-success text-center s20 bb m50" style="display: none;">
    Ваша заявка принята.<br>
    Наш менеджер свяжется с вами в ближайшее время.
  </div>
  <div class="form-partner-body">
  <?php /** @var CActiveForm $form */ ?>
    <?php $form = $this->beginWidget('CActiveForm', [
      'method' => 'post',
      'action' => ['form/formProvider'],
      'enableAjaxValidation' => true,
      'htmlOptions' => ['class' => 'form two-columns-form registration-form form-partner'],
    ]); ?>

    <div class="form--caption">Ждем вашего письма</div>

    <div class="form-group">
      <div class="form-row">
        <div class="form-label two-lines-label"> <?php echo $form->labelEx($model, 'orgname') ?></div>
        <div class="form-field quoted-field"><?php echo $form->textField($model, 'orgname', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'orgname') ?>
      </div>
      <div class="form-row">
        <div class="form-label"><?php echo $form->labelEx($model, 'domain') ?></div>
        <div class="form-field"><?php echo $form->textField($model, 'domain', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'domain') ?>
      </div>
    </div>

    <div class="form-group">
      <div class="form-row">
        <div class="form-label two-lines-label"><?php echo $form->labelEx($model, 'business') ?></div>
        <div class="form-field"><?php echo $form->textField($model, 'business', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'business') ?>
      </div>

      <div class="form-row">
        <div class="form-label"><?php echo $form->labelEx($model, 'region') ?></div>
        <div class="form-field"><?php echo $form->textField($model, 'region', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'region') ?>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label"><?php echo $form->labelEx($model, 'name') ?></div>
      <div class="form-field"><?php echo $form->textField($model, 'name', ['class' => 'inp']) ?></div>
      <?php echo $form->error($model, 'name') ?>
    </div>

    <div class="form-row">
      <div class="form-label"><?php echo $form->labelEx($model, 'office_position') ?></div>
      <div class="form-field"><?php echo $form->textField($model, 'office_position', ['class' => 'inp']) ?></div>
      <?php echo $form->error($model, 'office_position') ?>
    </div>

    <div class="form-group">
      <div class="form-row">
        <div class="form-label"><?php echo $form->labelEx($model, 'phone') ?></div>
        <div class="form-field"><?php echo $form->telField($model, 'phone', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'phone') ?>
      </div>

      <div class="form-row">
        <div class="form-label"><?php echo $form->labelEx($model, 'email') ?></div>
        <div class="form-field"><?php echo $form->textField($model, 'email', ['class' => 'inp']) ?></div>
        <?php echo $form->error($model, 'email') ?>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label"><?php echo $form->labelEx($model, 'comment') ?></div>
      <div class="form-field"><?php echo $form->textArea($model, 'comment', ['class' => 'inp']) ?></div>
      <?php echo $form->error($model, 'comment') ?>
    </div>

    <div class="form-submit">
      <?php
      echo CHtml::htmlButton('Отправить', [
        'ajax' => [
          'url' => $this->createUrl('form/formProvider'),
          'type' => 'post',
          'dataType' => 'json',
          'success' => 'function(response){
              var form = $("#'.$form->id.'");
              argilla.checkResponse(response, form);
            }',
          'error' => 'function(resp){alert(resp.responseText)}',
        ],
        'class' => 'btn submit-button small',
        'type' => 'submit',
      ])
      ?>
    </div>

    <?php $this->endWidget() ?>
  </div>

</div>
