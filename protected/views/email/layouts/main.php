<!doctype html>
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
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title><?php echo $subject?></title>
</head>
<body style="background: #d9d9d9; color: black; font-family: Tahoma, Verdana, Segoe, sans-serif; font-size: 14px; line-height: 1.5; margin: 0; padding: 0;">
  <div class="outer" style="background: #d9d9d9; color: black; font-family: Tahoma, Verdana, Segoe, sans-serif; font-size: 14px; line-height: 1.5; margin: 0; padding: 0;">
    <div class="wrapper" style="background-color: #f3f3f3; margin: auto; max-width: 600px;">

      <?php $this->renderPartial('frontend.views.email.layouts._header', $_data_)?>

      <?php echo $content; ?>

      <?php $this->renderPartial('frontend.views.email.layouts._footer', $_data_)?>

    </div>
  </div>
</body>
</html>