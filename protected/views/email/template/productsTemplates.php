<?php
/**
 * @var \CController $this
 * @var string $host
 * @var array $partsProducts
 * @var string $productTemplatePath
 */
?>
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
          <?php foreach($partsProducts as $partProducts) {?>
            <tr>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <?php if( isset($partProducts[0]) ) $this->renderInternal($productTemplatePath, array_merge($_data_, ['product' => $partProducts[0]]))?>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <?php if( isset($partProducts[1]) ) $this->renderInternal($productTemplatePath, array_merge($_data_, ['product' => $partProducts[1]]))?>
              </td>
              <td style="width: 10px">&nbsp;</td>
              <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
                <?php if( isset($partProducts[2]) ) $this->renderInternal($productTemplatePath, array_merge($_data_, ['product' => $partProducts[2]]))?>
              </td>
            </tr>
            <?php if( $partProducts !== end($partsProducts) ) {?>
              <tr>
                <td colspan="5" height="9" style="font-size: 0">&nbsp;</td>
              </tr>
            <?php }?>
          <?php }?>
        </table>
      </td>
      <td style="width: 100px">&nbsp;</td>
    </tr>
  </table>
</div>