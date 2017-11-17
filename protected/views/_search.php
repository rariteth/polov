<?php
/**
 * @var FController $this
 * @var $_data_
 */
?>

<form action="/search/" method="get" class="header--row header--search">
  <?php
  $this->widget('SearchWidget', array(
    'inputOptions' => array(
      'class' => 'inp',
      'placeholder' => 'Я ищу...'
    ),
    'value' => $this->id == 'search' && !empty(Yii::app()->request->getQuery('text')) ? Yii::app()->request->getQuery('text') : ''
  ));
  ?>
  <input type="submit" value="Найти">
  <span class="header--search-close only-mobile js-close-mobile-search"></span>
</form>