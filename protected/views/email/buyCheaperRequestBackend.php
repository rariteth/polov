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