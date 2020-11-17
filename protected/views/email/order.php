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
 * @var \argilla\order\entity\Order $order
 * @var array|TextBlock[] $contentList
 * @var array $_data_
 */
?>

<table style="width: 100%; margin: 0; background: url(<?php echo $host?>/i/email/line.png) repeat-x 50%;">
  <tr>
    <td style="padding: 80px 0 35px;">
      <table style="margin: auto;" cellpadding="0" cellspacing="0" width="1214" align="center">
        <tr>
          <td style="font-size: 48px; font-weight: bold; color: #595959; padding: 10px 0 15px;"><span style="background: #fff; padding: 0">Ваш заказ принят</span></td>
        </tr>
      </table>
    </td>
  </tr>
</table>

<div style="width:1214px;margin:auto;">

  <table cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td style="padding: 0; color: #595959;">
        <table>
          <tr>
            <td style="padding-bottom: 30px; line-height: 20px; font-size: 16px; color: #595959;">
              <div style="font-size: 22px; line-height: 30px; padding-bottom: 15px; font-weight: bold">
                Здравствуйте<?php echo $order->getBuyer()->getName() ? ', '.$order->getBuyer()->getName() : ''?>!
              </div>
              Благодарим Вас за&nbsp;совершение покупок на&nbsp;ПоловЪ.<br>
              Ваш заказ был успешно принят и&nbsp;находится в&nbsp;обработке.
            </td>
          </tr>
          <tr>
            <td style="font-size: 16px; line-height: 20px; padding-bottom: 15px;">
              Номер Вашего заказа: <span style="font-size: 20px; color: #f2874b; border-bottom: 2px dotted #c4c4c4"><?php echo $order->getId()?></span>
            </td>
          </tr>
          <tr>
            <td style="padding-bottom: 20px; line-height: 20px; font-size: 16px; color: #595959;">
              В&nbsp;ближайшее время наш менеджер свяжется с&nbsp;Вами для уточнения<br>
              необходимых нюансов, после чего&nbsp;Вы сможете оплатить заказ.<br><br>
              Мы&nbsp;отправим Ваш заказ в&nbsp;течение суток с&nbsp;момента поступления денег.
            </td>
          </tr>
          <tr>
            <td style="padding-top: 50px; font-size: 16px; line-height: 20px; padding-bottom: 25px;">
              <div style="font-size: 22px; line-height: 30px; font-weight: bold; padding-bottom: 15px">Дата и время заказа:</div>
              <?php echo Yii::app()->locale->dateFormatter->format('dd MMMM yyyy', $order->getCreatedAt()->getTimestamp())?>г. / <?php echo $order->getCreatedAt()->format('H:i');?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>

</div>
