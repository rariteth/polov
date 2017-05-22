<?php
/**
 * @var FController $this
 */
?>

<?php $this->renderPartial('/popups/_callback', $_data_)?>

<?php $this->renderPartial('/user/_login_popup', $_data_)?>

<?php //$this->renderPartial('/popups/_compare', $_data_)?>

<?php $this->renderPartial('/popups/_fastorder', $_data_)?>

<?php $this->renderPartial('/popups/_request', $_data_)?>

<?php // Рейтинг критиков ?>
<div class="popup tags-popup" id="tags-popup">
  <div class="popup--close js-close-popup"></div>
  <div class="js-ajax-data"></div>
</div>

<?php //if( $this->id != 'order' ) $this->renderPartial('/panel/panel', $_data_)?>