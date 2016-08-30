<?php
/**
 * @var array $subgroupList
 * @var ProductParameterName $parameter
 */
?>
<?php foreach($subgroupList as $subgroupIndex => $subgroup) { ?>
  <div class="params-section">
    <div class="s27 light half-m"><?php echo $subgroup['name'];?></div>
    <table class="params-table normal-m">
      <?php foreach($subgroup['items'] as $parameter) { ?>
        <tr>
          <th><?php echo $parameter->name?>:</th>
          <td><?php echo $parameter->value?></td>
        </tr>
      <?php } ?>
    </table>
  </div>
<?php } ?>