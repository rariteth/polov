<?php
/**
 * @var ErrorController $this
 */
?>
<header class="error-header">
  <div class="error-header--group">
    <a class="error-logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">Про Уют</a>
    <div class="error-slogan">профессиональный подход<br> к созданию уюта</div>
  </div>
</header>
<div class="error-text">
  <h1 class="error-code">404</h1>
  <div class="error-note">
    <p>
      Страница, на которую вы пытаетесь перейти, не найдена.
    </p>
    <a class="error-button" href="<?php echo $this->createUrl('index/index')?>">На главную</a>
    <?php // echo CHtml::encode($this->errorMessage); ?>
  </div>
</div>
