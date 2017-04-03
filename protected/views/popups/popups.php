<?php
/**
 * @var FController $this
 */
?>

<?php $this->renderPartial('/popups/_callback', $_data_)?>

<?php $this->renderPartial('/user/_login_popup', $_data_)?>

<?php //$this->renderPartial('/popups/_compare', $_data_)?>

<?php $this->renderPartial('/popups/_fastorder', $_data_)?>

<?php $this->purchaseRent->renderRentPopup(); ?>

<?php if( !in_array($this->id, array('order', 'compare', 'favorite')) ) $this->renderPartial('/panel/panel', $_data_)?>

<?php $this->renderPartial('/popups/_add_through_popup', $_data_)?>

<?php //$this->renderPartial('/popups/_regions', $_data_)?>

<?php $this->renderPartial('/popups/_delivery_calc', $_data_)?>
