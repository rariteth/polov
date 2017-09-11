<?php
/**
 * @var \CController $this
 * @var string $host
 * @var array $partsProducts
 * @var string $productTemplatePath
 * @var string $productRowTemplatePath
 * @var array $_data_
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
      <td style="align-content: center">
        <table width="534" cellpadding="0" cellspacing="0" style="margin: auto;">
          <?php foreach($partsProducts as $rowIndex => $partProducts) {?>
            <tr>
              <?php $this->renderInternal($productRowTemplatePath, array_merge($_data_, ['partProducts' => $partProducts, 'rowIndex' => $rowIndex, 'partsCount' => count($partsProducts)]))?>
            </tr>
            <?php if( $partProducts !== end($partsProducts) ) {?>
              <tr><td colspan="5" height="9" style="font-size: 0">&nbsp;</td></tr>
            <?php }?>
          <?php }?>
        </table>
      </td>
      <td style="width: 100px">&nbsp;</td>
    </tr>
  </table>
</div>