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
 * @var argilla\order\domains\Order $order
 * @var array|TextBlock[] $contentList
 * @var array $_data_
 */
?>
<table cellpadding="0" cellspacing="0" width="100%" style="background:url(<?php echo $host?>/i/email/pattern.png) no-repeat;" background="<?php echo $host?>/i/email/pattern.png">
  <tr>
    <td style="padding:0 60px;height:258px;color:#000">
      <div style="font-size:24px;font-weight:bold;line-height:30px;">
        благодарим вас за покупку<br> в нашем магазине
      </div>
      <table>
        <tr>
          <td colspan="2" style="padding-top:25px;line-height:0;font-size:0">
            <img src="<?php echo $host?>/i/email/separator.png" alt="" />
          </td>
        </tr>
        <tr>
          <td style="font-size:14px;color:#000;vertical-align:bottom;padding-top:25px">
            номер заказа
          </td>
          <td style="font-size:24px;font-weight:bold;color:#000;padding-left:20px;vertical-align:bottom;padding-bottom:2px;padding-top:25px">
            <?php echo $order->getId()?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>

<?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>
