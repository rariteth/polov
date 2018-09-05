<?php
/**
 * @var ErrorController $this
 */
?>
<div class="error-content">
  <div class="error-text">
    <div class="error-group">
      <h1 class="error-code">404</h1>
      <a class="error-button" href="<?php echo $this->createUrl('index/index')?>">На главную</a>
    </div>
    <div class="error-note">
      <p>
        Страница<br> недоступна<br> или отсутствует
      </p>
      <?php // echo CHtml::encode($this->errorMessage); ?>
    </div>
  </div>
</div>
<script>
    var url = document.location.pathname + document.location.search
    var url_referrer = document.referrer;
    var yaParams = {error404: {page: url, from: url_referrer}};
</script>