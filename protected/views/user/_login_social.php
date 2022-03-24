<div class="sm-auth m15" style="background-color: lightgreen;">
<?php /*?><a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'facebook'));?>" class="sm-fb"></a><?php */?>
  <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'vkontakte'));?>" class="sm-vk"></a>
  <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'twitter'));?>" class="sm-twit"></a>
  <a href="<?php echo $this->createUrl('user/socialLogin', array('service' => 'google_oauth'));?>" class="sm-gplus"></a>
</div>