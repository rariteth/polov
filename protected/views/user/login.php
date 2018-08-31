<?php
/**
 * @var UserController $this
 * @var FForm $loginForm
 */
?>
<div class="wrapper">
  <div class="auth-page--content">
    <div class="auth-page--description">
      <div class="auth-page--header">
        <div class="auth-page--header-content">
          <a class="auth-page--logo" href="<?php echo $this->createUrl('index/index')?>"></a>
          <?php if( ViewHelper::contact() ) {?>
            <div class="auth-page--phones">
              <?php foreach(ViewHelper::phones() as $phone) {?>
                <div class="item">
                  <a href="tel:<?php echo $phone->getClearPhone();?>">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a>
                </div>
              <?php }?>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="h1 auth-page--caption"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></div>

      <div class="auth-page--text">
        <p>
          Это доступ к уведомлениям о доставке ваших заказов, ко всей статистике заказов
        </p>
        <p>
          Здесь удобно прослеживать статусы оплаты, логистику, можно распечатать счет или сохранить его в формате PDF
        </p>
      </div>
    </div>

    <div class="auth-page--form">
      <h1 class="h1 auth-page--form-caption">Вход в личный кабинет</h1>
      <?php echo $loginForm->render();?>
      <div class="auth-page--form-footer">
        <a href="<?php echo $this->createUrl('user/tokenRestore');?>">Получить ссылку</a>
        <?php /*<a href="<?php echo $this->createUrl('user/registration');?>">Регистрация</a>*/ ?>
      </div>
    </div>
  </div>
</div>
