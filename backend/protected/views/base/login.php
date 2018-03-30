<?php
/**
 * @var BController $this
 * @var TbActiveForm $form
 * @var LoginForm $model
 */
?>

<div class="login-box">

  <?php if( !$this->popup ) { ?>
    <img title="Argilla" alt="Argilla" src="<?php echo Yii::app()->homeUrl?>/i/sp.gif" />
    <div class="login-logo">Авторизация</div>
  <?php } ?>

  <div class="login-box-body">

    <p class="login-box-msg">Для входа в систему управления нужно ввести ваш личный логин и пароль</p>

    <?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', [
      'id' => 'verticalForm',
      'enableClientValidation' => true,
      'clientOptions' => ['validateOnSubmit' => true]
      ]);?>

      <div class="form-group">
        <?php echo $form->textFieldRow($model, 'username', array('class' => 'form-control', 'errorOptions' => ['class' => 'text-red'])); ?>
      </div>

      <div class="form-group has-feedback">
        <?php echo $form->passwordFieldRow($model, 'password', array('class' => 'form-control', 'errorOptions' => ['class' => 'text-red'])); ?>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>

      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox">
            <?php echo $form->checkboxRow($model, 'rememberMe'); ?>
          </div>

        </div>
        <div class="col-xs-4">
          <?php $this->widget('bootstrap.widgets.TbButton', ['buttonType' => 'submit', 'label' => 'Войти', 'htmlOptions' => ['class' => 'btn btn-primary btn-block btn-flat']]); ?>
        </div>
      </div>

    <?php $this->endWidget(); ?>
  </div>
</div>