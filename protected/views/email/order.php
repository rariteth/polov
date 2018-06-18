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

<table style="width: 100%; margin: 0; background: url(<?php echo $host?>/i/email/line.png) repeat-x 50%;">
  <tr>
    <td style="padding: 20px 0;">
      <table style="margin: auto;" cellpadding="0" cellspacing="0" width="800" align="center">
        <tr>
          <td style="text-align: center; font-size: 38px; color: #000; padding: 10px 0 15px;"><span style="background: #fff; padding: 0 20px;">Ваш заказ принят</span></td>
        </tr>
      </table>
    </td>
  </tr>
</table>

<div style="width:780px;margin:auto;">

  <table cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td style="vertical-align: top;">
        <img src="<?php echo $host?>/i/email/email.png" />
      </td>
      <td style="padding: 10px 0 10px 25px; color: #000;">
        <table>
          <tr>
            <td style="padding-bottom: 30px; line-height: 30px; font-size: 22px; color: #000;">
              Здравствуйте, Иван Сергеевич!<br>
              Благодарим Вас за совершение покупок на oboi-ma.ru!<br>
              Ваш заказ был успешно принят и находится<br>
              в обработке.
            </td>
          </tr>
          <tr>
            <td style="font-size: 36px; line-height: 46px; padding-bottom: 35px;">
              <table>
                <tr>
                  <td style="color: #828282;">Номер:</td>
                  <td style="color: #000; padding-left: 15px;"><?php echo $order->getId()?></td>
                </tr>
                <tr>
                  <td style="color: #828282;">Дата:</td>
                  <td style="color: #000; padding-left: 15px;">2018-01-01 12:00</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding-bottom: 20px; line-height: 30px; font-size: 22px; color: #000;">
              В ближайшее время наш менеджер свяжется с Вами<br>
              для уточнения необходимых нюансов, после чего<br>
              Вы сможете оплатить заказ.<br>
              Мы отправим Ваш заказ в течение суток с момента<br>
              поступления денег.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>

</div>
