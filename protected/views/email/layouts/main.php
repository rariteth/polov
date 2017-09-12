<!doctype html>
<?php
/**
 * @var CController|MailRenderBehavior|CommonBehavior $this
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
 * @var array $_data_
 */
?>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title><?php echo $subject?></title>
  <style>
    * {
      margin: 0;
      padding: 0;
    }
  </style>
</head>
<body>

  <div style="background:#efefef;">
    <div style="width: 800px; max-width: 800px; min-width: 800px; margin: auto; color:#4f4f4f;font-family:sans-serif;font-size:14px;line-height:1.2;">
      <?php $this->mailRender('frontend.views.email.layouts._header', $_data_)?>
        <div style="background:#fff; min-height: 400px;">
          <?php echo $content; ?>
        </div>
      <?php $this->mailRender('frontend.views.email.layouts._footer', $_data_)?>
    </div>
  </div>

</body>
</html>