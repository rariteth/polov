<tr class="">
  <th class=""><label>Ошибки</label></th>
  <td>
    <?php
    $this->widget('BGridView', array(
      'dataProvider' => $model->getMessagesDataProvider(),
      'template' => "{items}\n{pager}\n{scripts}",
      'filter' => $model,
      'columns' => array(
        array('name' => 'text'),
      ),
    ));
    ?>
  </td>
</tr>