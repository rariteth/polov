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
 */
?>
<?php
$fields = [
  'Номер заказа' => $order->getExternalId() ? $order->getExternalId() : $order->getId(),
  'ФИО' => $order->getBuyer()->getName(),
  'E-mail' => $order->getBuyer()->getEmail(),
  'Телефон' => $order->getBuyer()->getPhone(),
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

<div style="margin-bottom: 20px">
  <?php $this->renderPartial('frontend.views.email._order_products', $_data_)?>
</div>