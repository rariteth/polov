<?php
/**
 * @var @var CController|MailRenderBehavior|CommonBehavior $this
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

<div style="width:100%;padding:20px 0 65px;">

  <table style="margin:auto;" cellpadding="0" cellspacing="0" width="1214" align="center">
    <tr>
      <td style="width: 526px; color: #888888; font-size: 12px; line-height: 16px;">
        Если Вам необходима помощь или у Вас возникли вопросы по Вашему заказу,
        напишите нам на <?php foreach($emails as $email) {?><a href="mailto:<?php echo $email->value?>" style="text-decoration:none;color:#595959;" target="_blank"><?php echo $email->value?></a><?php }?> или позвоните по телефону 8 495 201-19-95.
        Пожалуйста, не забудьте указать в письме номер Вашего заказа.
      </td>
      <td></td>
    </tr>
  </table>

</div>
