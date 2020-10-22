<?php
/**
 * @var FController $this
 */
?>

<div class="not-small-mobile">
  <?php
  $this->widget('FBreadcrumbs', array(
    'links' => $this->breadcrumbs,
    'htmlOptions' => array('class' => 'breadcrumbs'),
  ));
  ?>
</div>
<div class="only-small-mobile">
  <button class="mobile-back-link js-history-back">Назад</button>
</div>

<?php
