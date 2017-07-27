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
<div style="background: #f7f5f5">
  <table width="100%" cellpadding="0" cellspacing="0" background="<?php echo $host?>/i/email/top.jpg" style="margin-bottom: 25px; background-image: url(<?php echo $host?>/i/email/top.jpg); background-repeat: no-repeat">
    <tr>
      <td style="padding-left: 27px; padding-top: 40px; padding-bottom: 40px; color: #f7f5f5; font-size: 15px">
        <div style="text-transform: uppercase; margin-bottom: 10px">Уважаемый(ая) <?php echo !empty($order->getBuyer()->getName()) ? $order->getBuyer()->getName() : ''; ?>!</div>
        <div style="margin-bottom: 5px;">
          <img src="<?php echo $host?>/i/email/separator.png" alt="" />
        </div>
        <div style="line-height: 1.5">
          У вас осталось <span style="font-size: 25px">586</span> бонусных балов.<br>
          Напоминаем вам, что вы можете их потратить<br>
          до 05/07/17. Желаем вам приятных покупок!
        </div>
      </td>
    </tr>
  </table>

  <div style="padding: 0 27px 20px; font-weight: bold; font-size: 18px; background: #f7f5f5;">
    <div style="font-size: 14px; margin-bottom: 2px; text-align: center;">
      ПЕРСОНАЛЬНОЕ ПРЕДЛОЖЕНИЕ
    </div>
    <div style="text-align: center; margin-bottom: 10px">
      <img src="<?php echo $host?>/i/email/black-separator.png" alt="" />
    </div>

    <table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td style="width: 100px">&nbsp;</td>
        <td>
          <table width="534" cellpadding="0" cellspacing="0">
            <tr>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="5" height="9" style="font-size: 0">&nbsp;</td>
            </tr>
            <tr>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <div style="text-align: right; font-size: 10px">10467</div>
                <div style="height: 172px; max-height: 172px; padding-bottom: 10px">
                  <a href="">
                    <img src="http://kupimvamvino.dev.shogo.ru/f/product/pre_vino_lopes_morenas_santa_cruz_semi_sweet_935.jpg" style="max-height: 172px" />
                  </a>
                </div>
                <div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
                  <a href="" style="color: #4f4f4f; font-size: 10px; text-decoration: none">Вино "Chevalier Lacassan" Blanc Moelleux</a>
                </div>
                <div style="padding: 10px 0 15px">
                  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
                </div>
                <div style="padding-bottom: 12px; font-size: 11px">
                  Цена
                  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px">518</span>
                  руб.
                </div>
                <div style="margin-bottom: 7px;">
                  <a href="" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
                </div>
              </td>
            </tr>
          </table>
        </td>
        <td style="width: 100px">&nbsp;</td>
      </tr>
    </table>
  </div>



  <div style="text-align: center; padding-top: 15px; padding-bottom: 50px; font-size: 25px; line-height: 1; background: #f7f5f5;">
    <div style="margin-bottom: 10px">
      <a href="" style="color: #4f4f4f; font-size: 12px">Отписаться от рассылки</a>
    </div>
    <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
      <img src="<?php echo $host?>/i/email/gray-logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
    </a>
  </div>
</div>