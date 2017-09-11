<?php
/**
 * @var \CController $this
 * @var string $host
 * @var array $partProducts
 * @var string $productTemplatePath
 * @var array $_data_
 * @var integer $rowIndex
 * @var integer $partsCount
 */
?>
<?php
$colspan = 0;
$countBlocks = count($partProducts);
$showSpaceBlock = false;
$showDelimiter = true;
?>

<?php foreach($partProducts as $index => $product) {?>
  <td style="padding: 8px; background: #fff; text-align: center; color: #4f4f4f">
    <?php $this->renderInternal($productTemplatePath, array_merge($_data_, ['product' => $product]))?>
  </td>

  <?php if( $partsCount === 1 ) {

    if( $countBlocks == 1 )
    {
      $showDelimiter = false;
      $showSpaceBlock = false;
    }
    else if( $countBlocks == 2  )
    {
      if( $index === 1 )
        $showDelimiter = false;
    }
    else if( $countBlocks == 3  )
    {
      if( $index === 2 )
        $showDelimiter = false;
    }

  } else if( $partsCount > 1 ) {

    if( $countBlocks == 1 )
    {
      $showDelimiter = false;
      $showSpaceBlock = true;
      $colspan = 4;
    }
    else if( $countBlocks == 2 )
    {
      if( $index === 1 )
      {
        $showDelimiter = false;
        $showSpaceBlock = true;
        $colspan = 2;
      }
    }
    else if( $countBlocks == 3  )
    {
      if( $index === 2 )
        $showDelimiter = false;
    }
  }?>

  <?php if( $showDelimiter ) {?>
    <td style="width: 10px">&nbsp;</td>
  <?php }?>

  <?php if( $showSpaceBlock ) {?>
    <td <?php if( !empty($colspan) ) echo 'colspan="'.$colspan.'"'?>>&nbsp;</td>
  <?php }?>
<?php }?>