<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
$a = 0;
?>

<div style="text-align: center; padding: 30px 0 60px">
  Для подтверждения подписки на <a href="<?php echo $blogBaseUrl ?>" target="_blank" style="color: #3f3f3f">блог</a> kupimvamvino
  <a href="<?php echo $confirmUrl ?>" target="_blank" style="font-weight: bold; font-size: 16px; color: #3f3f3f">пройдите по ссылке</a>
</div>

<div style="text-align: center; padding-top: 25px; padding-bottom: 15px; font-size: 25px; line-height: 1">
  <div>По всем вопросам звоните</div>
  <div style="font-weight: bold; line-height: 1.2; margin-bottom: 15px"><?php echo $phone->value?> <?php echo $phone->description?></div>
  <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
    <img src="<?php echo $host?>/i/email/gray-logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
  </a>
</div>