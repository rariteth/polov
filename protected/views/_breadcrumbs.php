<?php
/**
 * @var FController $this
 */
$this->widget('FBreadcrumbs', array(
  'links' => $this->breadcrumbs,
  'encodeLabel' => false,
  'htmlOptions' => array('class' => 'breadcrumbs'),
));