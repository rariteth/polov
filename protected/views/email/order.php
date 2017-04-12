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
<div class="caption" style="background: url(<?php echo $host?>/i/emal/caption-bg.png); color: white; font-size: 40px; font-weight: bold; height: 100px; line-height: 100px; max-height: 100px; text-align: center; text-transform: uppercase;">
  <span style="background: #129dde; padding: 8px 18px;">Ваш заказ принят.</span>
</div>
<div class="container content" style="padding: 0 20px; padding-bottom: 20px; padding-top: 7px;">
  <div class="s21 m10" style="font-size: 21px; line-height: 1.5; margin-bottom: 1em;">Здравствуйте<?php echo !empty($order->getBuyer()->getName()) ? ', '.$order->getBuyer()->getName() : ''; ?>!</div>
  <div class="s14 m10" style="font-size: 14px; line-height: 1.5; margin-bottom: 1em;">
    <p style="margin: 0; padding: 0;">
      Благодарим Вас за совершение покупок на <a href="<?php echo $host?>" target="_blank" style="color: black; text-decoration: none;"><?php echo $project?></a>.<br>
      Ваш заказ был успешно принят и находится в обработке.
    </p>
    <p style="font-size: 28px; line-height: 1.5; margin: 0; margin-top: 5px; padding: 0; padding-left: 128px;" class="s28">
      Номер заказа: <?php echo $order->getId()?><br>
      Дата: <?php echo $order->getCreatedAt()->format('d.m.Y H:i')?>
    </p>
    <p style="margin: 0; margin-top: 10px; padding: 0;">
      В ближайшее время наш менеджер свяжется с Вами для уточнения необходимых нюансов, после чего Вы сможете оплатить заказ.
    </p>
  </div>

  <?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>

  <?php if( isset($orderGift) && $orderGift->hasGifts() ) {?>
    <div class="gifts-block" style="background: white; border: 6px solid #89b900; padding: 15px 10px 15px 5px;">
      <table class="gifts-header" style="color: #89b900; text-transform: uppercase; white-space: nowrap; width: 100%;">
        <tr>
          <td class="s30 bb" style="font-size: 30px; font-weight: bold; line-height: 1.5; vertical-align: bottom;">
            + Подарки
          </td>
          <td class="s18" style="font-size: 18px; line-height: 1.5; padding-bottom: 5px; text-align: right; vertical-align: bottom;">
            на общую сумму <?php echo PriceHelper::price($orderGift->getGiftPrice(), ' руб.');?>
          </td>
        </tr>
      </table>
    </div>
  <?php }?>

  <?php if( $contentList = TextBlock::model()->getByLocation('basket_email') ) {?>
    <?php foreach($contentList as $contentItem) {?>
      <?php if( $contentItem->image->isNotEmpty() ) {?>
        <div style="margin-bottom: 10px">
          <img src="<?php echo $host.$contentItem->image?>" alt="" width="100%" />
        </div>
      <?php }?>
      <?php if( !empty(trim($contentItem->content)) ) {?>
        <?php echo $contentItem->content?>
      <?php }?>
    <?php }?>
  <?php }?>

  <?php /* if( $creditUrlList = CreditSystem::getUrlList($order->getId()) ) {?>
    <div style="text-align: center; font-weight: bold; padding-bottom: 20px; font-size: 16px; line-height: 1.2; padding-top: 20px">
      Оформить кредит через систему:
    </div>
    <div style="text-align: center">
      <?php foreach($creditUrlList as $name => $url) {?>
        <?php echo CHtml::link($name, $url, ['target' => '_blank', 'style' => 'background: #89b900; color: #fff; padding: 10px 20px; font-dize: 18px; text-decoration: none; margin: 0 20px']);?>
      <?php }?>
    </div>
  <?php } */?>
</div>