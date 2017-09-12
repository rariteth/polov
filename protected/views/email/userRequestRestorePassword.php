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
 * @var string $userName
 * @var string $restoreUrl
 */
?>
<div style="font-size: 24px; font-weight: bold; text-align: center; margin-bottom: 30px; padding-top: 40px">
  ВОССТАНОВЛЕНИЕ ПАРОЛЯ НА САЙТЕ <?php echo strtoupper($project)?>
</div>

<div style="padding: 0 20px">
  <div style="margin-bottom: 20px">
    <div style="font-size: 24px">Здравствуйте<?php echo !empty($userName) ? ', '.$userName : ''; ?>!</div><br />
    <div style="padding-left: 27px; padding-top: 40px; padding-bottom: 40px; font-size: 15px">
      Для продолжения процедуры восстановления вам необходимо перейди по ссылке:<br>
      <a href="<?php echo $restoreUrl?>"><?php echo $restoreUrl?></a>
    </div>
  </div>
</div>
