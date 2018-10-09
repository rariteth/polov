<?php
/**
 * @var CController $this
 * @var Contacts $model
 */

$fields = [
  //'Имя' => CHtml::encode($model->name),
  'Телефон' => CHtml::encode($model->phone),
  //'E-mail' => CHtml::encode($model->email),
  'Текст сообщения' => CHtml::encode($model->content),
];

if( !($sourceUrl = Yii::app()->request->getParam('sourceUrl')) )
  $sourceUrl = Yii::app()->request->hostInfo.Yii::app()->request->url;

$fields['Форма отправлена со страницы'] = CHtml::link($sourceUrl, $sourceUrl, ['target' => '_blank']);
?>

<?php  if( !empty($fields) ) {?>
  <table width="98%">
    <?php foreach($fields as $label => $value) {?>
      <tr>
        <td nowrap="nowrap" valign="top" style="width: 150px"><?php echo $label; ?>:</td>
        <td><?php echo $value; ?></td>
      </tr>
    <?php }?>
  </table>
<?php }?>