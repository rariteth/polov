<?php
/**
 * @var UserProfileController $this
 */
?>
<div class="profile-menu">
  <?php $this->widget('FMenu', array(
    'items' => $this->getMenu(),
    'encodeLabel' => false,
    'hideEmptyItems' => false,
    'activateParents' => true
  ))?>
</div>