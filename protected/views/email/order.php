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
 * @var OrderGift $orderGift
 * @var array|TextBlock[] $contentList
 */
?>
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 25px">
  <tr>
    <td style="padding-left: 27px; padding-top: 17px; color: #757575">
      <div style="font-size: 25px; line-height: 1.5; margin-bottom: .5em;">Уважаемый(ая) <?php echo !empty($order->getBuyer()->getName()) ? $order->getBuyer()->getName() : ''; ?>!</div>
      <div style="line-height: 1.5">
        Благодарим Вас за заказ<br>
        <a href="<?php echo $host?>" target="_blank" style="color: #757575">в интернет-магазине Kupimvamvino</a>!<br>
        Ваш заказ принят в обработку.<br>
      </div>
    </td>
    <td style="background: #e3d9c8; padding: 27px 30px 17px; text-align: center;">
      <div style="font-size: 18px; line-height: 1.2">Номер Вашего заказа</div>
      <div style="font-size: 32px; line-height: 1.5; font-weight: bold; margin-bottom: 5px"><?php echo $order->getId()?></div>
      <?php /*
      <div style="text-align: left">
        <div style="margin-bottom: 7px">
          <a href="" target="_blank" style="color: #4f4f4f"><img src="<?php echo $host?>/i/email/cart-icon.png" style="margin-right: 15px; vertical-align: middle;" /> Отслеживать заказ</a>
        </div>
        <a href="" target="_blank" style="color: #4f4f4f"><img src="<?php echo $host?>/i/email/cancel-icon.png" style="margin-right: 15px; vertical-align: middle;" />Аннулировать заказ</a>
      </div>
      */?>
    </td>
  </tr>
</table>

<div style="padding: 0 27px 20px; font-weight: bold; font-size: 18px;">
  Вы заказали следующие товары:
</div>
<?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>



<div style="padding-top: 25px; padding-bottom: 15px; padding-left: 20px; padding-right: 20px; font-size: 18px; line-height: 1">

  <div>В связи с новогодним ажиотажем и официальными выходными днями у поставщиков до 9 января возможны перебои с отгрузками. Сроки выполнения Ваших заявок могут быть увеличены.</div>
  <div>Мы продолжаем принимать Ваши заявки и консультировать Вас:</div>

  <div style="padding-top: 10px; text-align: center;"> c 31 декабря по 1 января - нерабочие дни</div>
  <div style="text-align: center;"> c 2 января по 8 января - с 9:00 до 18:00</div>
  <div style="text-align: center;"> с 9 января - с 9:00 до 21:00</div>

</div>


<div style="text-align: center; padding-top: 25px; padding-bottom: 15px; font-size: 25px; line-height: 1">
  <div style="font-size: 30px; font-weight: bold; line-height: 1.1">Большое спасибо за покупку!</div>
  <div>По всем вопросам звоните</div>
  <div style="font-weight: bold; line-height: 1.2; margin-bottom: 25px"><?php echo $phone->value?> <?php echo $phone->description?></div>
  <div style="margin-bottom: 30px; text-align: center; line-height: 1.2; font-size: 17px;">
    Статус Вашей заявки Вы можете узнать в личном кабинете
    <div style="font-size: 15px; line-height: 2;">
      <a href="https://kupimvamvino.ru/user/data/" target="_blank" style="color: #6f6c68">https://kupimvamvino.ru/user/data/</a>
    </div>
  </div>
  <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
    <img src="<?php echo $host?>/i/email/gray-logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
  </a>
</div>
