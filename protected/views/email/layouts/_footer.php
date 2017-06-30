<?php
/**
 * @var CController $this
 *
 * @var Email $sender
 * @var string $subject
 * @var string $host
 * @var string $project
 * @var string $content
 * @var ContactField[] $emails
 * @var ContactField $email
 * @var ContactField[] $phones
 * @var ContactField $phone
 */
?>
<div style="text-align: center; padding-top: 25px; padding-bottom: 15px; font-size: 25px; line-height: 1">
  <div>По всем вопросам звоните</div>
  <div style="font-weight: bold; line-height: 1.2; margin-bottom: 15px"><?php echo $phone->value?> <?php echo $phone->description?></div>
  <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
    <img src="<?php echo $host?>/i/email/gray-logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
  </a>
</div>
