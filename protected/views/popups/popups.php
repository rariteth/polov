<?php
/**
 * @var FController $this
 */
?>

<?php $this->renderPartial('/popups/_callback', $_data_)?>

<?php $this->renderPartial('/popups/_installment', $_data_)?>

<?php $this->renderPartial('/popups/_montaj', $_data_)?>

<?php $this->renderPartial('/popups/_samples', $_data_)?>

<?php $this->renderPartial('/popups/_dump_form', $_data_)?>

<?php // $this->renderPartial('/user/_login_popup', $_data_)?>

<?php //$this->renderPartial('/popups/_compare', $_data_)?>

<?php if( $this->id != 'order' ) $this->renderPartial('/popups/_fastorder', $_data_)?>

<?php //$this->renderPartial('/popups/_request', $_data_)?>

<?php //if( $this->id != 'order' ) $this->renderPartial('/panel/panel', $_data_)?>

<?php $this->renderPartial('/product/_quick_view', $_data_)?>
<?php $this->renderPartial('/popups/_reviews', $_data_)?>

<?php $this->renderPartial('/popups/_city', $_data_)?>
