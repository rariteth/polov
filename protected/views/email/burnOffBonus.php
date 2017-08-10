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
 *
 * @var string $score
 * @var string $days
 * @var string $burnDate
 * @var string $scoreText
 * @var string $dayText
 * @var string $unsubscribeUrl
 * @var string $userId
 */
?>
<div style="background: #f7f5f5">
  <table width="100%" cellpadding="0" cellspacing="0" background="<?php echo $host?>/i/email/top.jpg" style="margin-bottom: 25px; background-image: url(<?php echo $host?>/i/email/top.jpg); background-repeat: no-repeat">
    <tr>
      <td style="padding-left: 27px; padding-top: 40px; padding-bottom: 40px; color: #f7f5f5; font-size: 15px">
        <div style="text-transform: uppercase; margin-bottom: 10px">Уважаемый(ая) <?php echo !empty($name) ? $name : ''; ?>!</div>
        <div style="margin-bottom: 5px;">
          <img src="<?php echo $host?>/i/email/separator.png" alt="" />
        </div>
        <div style="line-height: 1.5">
          У вас осталось <span style="font-size: 25px"><?php echo $score;?></span> бонусных <?php echo $scoreText;?>.<br>
          Напоминаем вам, что вы можете их потратить<br>
          до <?php echo $burnDate;?>. Желаем вам приятных покупок!
        </div>
      </td>
    </tr>
  </table>

  <?php $templatePath = GlobalConfig::instance()->rootPath.'/f/mailTemplates/'.$userId.'.template'?>
  <?php if( file_exists($templatePath) ) {?>
    <?php echo $this->renderInternal($templatePath)?>
  <?php }?>

  <div style="text-align: center; padding-top: 15px; padding-bottom: 50px; font-size: 25px; line-height: 1; background: #f7f5f5;">
    <div style="margin-bottom: 10px">
      <a href="<?php echo $host.'/'.$unsubscribeUrl;?>" target="_blank" style="color: #4f4f4f; font-size: 12px">Отписаться от рассылки</a>
    </div>
    <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
      <img src="<?php echo $host?>/i/email/gray-logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
    </a>
  </div>
</div>