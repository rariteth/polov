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

<div class="footer" style="padding-bottom: 20px; padding-top: 20px;">
  <div class="container" style="padding: 0 20px;">
    <div class="m15" style="margin-bottom: 1.5em;">
      <p style="margin: 0; padding: 0;">
        Если Вам необходима помощь или у Вас возникли вопросы по Вашему заказу,<br>
        напишите нам на <a href="mailto:info@sportiv.ru" style="color: #129dde; text-decoration: underline;">info@sportiv.ru</a>
      </p>
      <p style="margin: 0; margin-top: 10px; padding: 0;">
        или позвоните по телефону <span class="bb s20" style="font-size: 20px; font-weight: bold; line-height: 1.5;">8 (800) 100-05-03</span>
      </p>
      <p style="margin: 0; margin-top: 10px; padding: 0;">
        Пожалуйста, не забудьте указать в письме номер Вашего заказа.
      </p>
      <p class="gray" style="color: #949494; line-height: 1.2; margin: 0; margin-top: 10px; padding: 0;">
        С уважением,<br>
        команда Sportiv
      </p>
    </div>
    <div class="text-center" style="text-align: center;">
      <a href="<?php echo $host ?>" target="_blank" style="color: black; text-decoration: none;">
        <img src="<?php echo $host?>/i/email/sportiv-sign.png" alt="">
      </a><br>
      <a href="<?php echo $host ?>" target="_blank" class="blue-link" style="color: #129dde; text-decoration: underline;">
        sportiv.ru
      </a>
    </div>
  </div>
</div>
