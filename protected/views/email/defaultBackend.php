<?php
/**
 * @var array|null $fields
 * @var array|null $exceptedAttributes
 * @var CModel|null $model
 */
?>
<?php
  $modelFields = isset($fields) ? $fields : array();
  if( isset($model) && $model instanceof CModel )
  {
    foreach($model->getAttributes() as $attribute)
    {
      $label = $model->getAttributeLabel($attribute);

      if( isset($exceptedAttributes) && in_array($attribute, $exceptedAttributes ) )
        continue;

      if( !empty($model->getAttribute($attribute)) && !isset($modelFields[$label])  )
        $modelFields[$label] = $model->getAttribute($attribute);
    }
  }

  if( !($sourceUrl = Yii::app()->request->getParam('sourceUrl')) )
  {
    $sourceUrl = Yii::app()->request->hostInfo.Yii::app()->request->url;
  }

  $modelFields['Форма отправлена со страницы'] = CHtml::link($sourceUrl, $sourceUrl, ['target' => '_blank']);
?>

<?php  if( !empty($modelFields) ) {?>
  <br>
  <table width="98%">
      <?php foreach($modelFields as $label => $value) {?>
        <tr>
          <td nowrap="nowrap" valign="top" style="width: 150px; padding-left: 28px; padding-right: 28px; line-height: 1.5;"><?php echo $label; ?>:</td>
          <td style="padding-left: 28px; padding-right: 28px;  line-height: 1.5;"><?php echo $value; ?></td>
        </tr>
      <?php }?>
  </table>
  <br>
  <hr style="border-top: 1px solid #c5c5c5; margin-left: 28px; margin-right: 28px;">
<?php }?>

