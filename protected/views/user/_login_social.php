<div class="sm-auth">
  <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'facebook'));?>" class="sm-fb"></a>
  <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'vkontakte'));?>" class="sm-vk"></a>
  <?php /* <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'twitter'));?>" class="sm-twit"></a> */ ?>
  <?php /* <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'google_oauth'));?>" class="sm-gplus"></a> */ ?>
</div>