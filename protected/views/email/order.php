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
 * @var Order $model
 */
?>
<div class="caption" style="background: url(http://sportiv-new.dev.shogo.ru/i/email/caption-bg.png); color: white; font-size: 40px; font-weight: bold; height: 100px; line-height: 100px; max-height: 100px; text-align: center; text-transform: uppercase;">
  <span style="background: #129dde; padding: 8px 18px;">Ваш заказ принят.</span>
</div>

<div class="container content" style="padding: 0 20px; padding-bottom: 20px; padding-top: 7px;">
  <div class="s21 m10" style="font-size: 21px; line-height: 1.5; margin-bottom: 1em;">Здравствуйте<?php echo !empty($model->name) ? ', '.$model->name : ''; ?>!</div>
  <div class="s14 m10" style="font-size: 14px; line-height: 1.5; margin-bottom: 1em;">
    <p style="margin: 0; padding: 0;">
      Благодарим Вас за совершение покупок на <a href="<?php echo $host?>" target="_blank" style="color: black; text-decoration: none;"><?php echo $project?></a>.<br>
      Ваш заказ был успешно принят и находится в обработке.
    </p>
    <p style="font-size: 28px; line-height: 1.5; margin: 0; margin-top: 5px; padding: 0; padding-left: 128px;" class="s28">
      Номер заказа: <?php echo $model->id?><br>
      Дата: <?php echo $model->getDate()?>
    </p>
    <p style="margin: 0; margin-top: 10px; padding: 0;">
      В ближайшее время наш менеджер свяжется с Вами для уточнения необходимых нюансов, после чего Вы сможете оплатить заказ.
    </p>
  </div>

  <?php echo Yii::app()->controller->renderPartial('frontend.views.email._order_products', $_data_); ?>

  <?php if( $model->hasGifts() ) {?>
    <div class="gifts-block" style="background: white; border: 6px solid #89b900; padding: 15px 10px 15px 5px;">
      <table class="gifts-header" style="color: #89b900; text-transform: uppercase; white-space: nowrap; width: 100%;">
        <tr>
          <td class="s30 bb" style="font-size: 30px; font-weight: bold; line-height: 1.5; vertical-align: bottom;">
            + Подарки
          </td>
          <td class="s18" style="font-size: 18px; line-height: 1.5; padding-bottom: 5px; text-align: right; vertical-align: bottom;">
            на общую сумму <?php echo PriceHelper::price($model->getGiftPrice(), ' руб.');?>
          </td>
        </tr>
      </table>
      <?php /*
      <table class="gifts-table" style="text-align: center; width: 100%;">
        <tr>
          <td style="padding: 10px 5px;">
            <div class="gift-image" style="height: 160px; line-height: 160px; max-height: 160px;">
              <a href="" target="_blank" style="color: black; text-decoration: none;"><img src="http://sportiv-new.dev.shogo.ru/f/product/product-2.jpg" alt="" style="max-height: 100%;"></a>
            </div>
            <a href="" target="_blank" class="s18 bb uppercase" style="color: black; font-size: 18px; font-weight: bold; line-height: 1.5; text-decoration: none; text-transform: uppercase;">Джерси CUBE Roundneck Jersey L/S Action Team</a>
          </td>
          <td style="padding: 10px 5px;">
            <div class="gift-image" style="height: 160px; line-height: 160px; max-height: 160px;">
              <a href="" target="_blank" style="color: black; text-decoration: none;"><img src="http://sportiv-new.dev.shogo.ru/f/product/product-3.jpg" alt="" style="max-height: 100%;"></a>
            </div>
            <a href="" target="_blank" class="s18 bb uppercase" style="color: black; font-size: 18px; font-weight: bold; line-height: 1.5; text-decoration: none; text-transform: uppercase;">Носки CUBE Race Cut Sock LTD</a>
          </td>
        </tr>
        <tr>
          <td style="padding: 10px 5px;">
            <div class="gift-image" style="height: 160px; line-height: 160px; max-height: 160px;">
              <a href="" target="_blank" style="color: black; text-decoration: none;"><img src="http://sportiv-new.dev.shogo.ru/f/product/product-4.jpg" alt="" style="max-height: 100%;"></a>
            </div>
            <a href="" target="_blank" class="s18 bb uppercase" style="color: black; font-size: 18px; font-weight: bold; line-height: 1.5; text-decoration: none; text-transform: uppercase;">Джерси CUBE Roundneck Jersey L/S Action Team</a>
          </td>
          <td style="padding: 10px 5px;">
            <div class="gift-image" style="height: 160px; line-height: 160px; max-height: 160px;">
              <a href="" target="_blank" style="color: black; text-decoration: none;"><img src="http://sportiv-new.dev.shogo.ru/f/product/product-5.jpg" alt="" style="max-height: 100%;"></a>
            </div>
            <a href="" target="_blank" class="s18 bb uppercase" style="color: black; font-size: 18px; font-weight: bold; line-height: 1.5; text-decoration: none; text-transform: uppercase;">Носки CUBE Race Cut Sock LTD</a>
          </td>
        </tr>
      </table>
       */?>
    </div>
  <?php }?>

  <?php if( $creditUrlList = CreditSystem::getUrlList($model->id) ) {?>
    <div style="text-align: center; font-weight: bold; padding-bottom: 20px; font-size: 16px; line-height: 1.2; padding-top: 20px">
      Оформить кредит через систему:
    </div>
    <div style="text-align: center">
      <?php foreach($creditUrlList as $name => $url) {?>
        <?php echo CHtml::link($name, $url, ['target' => '_blank', 'style' => 'background: #89b900; color: #fff; padding: 10px 20px; font-dize: 18px; text-decoration: none; margin: 0 20px']);?>
      <?php }?>
    </div>
  <?php }?>
</div>