<?php
/**
 * @var ProductParameterName[] $parameters
 */
?>
<?php if( $part = Arr::divide($parameters, 2) ) { ?>
  <?php foreach($part as $i => $params) { ?>
    <div class="params-section">
      <table class="params-table normal-m" id="card-params">
        <?php foreach($params as $parameter) { ?>
          <tr>
            <th><?php echo $parameter->name?>:</th>
            <td><?php echo $parameter->value?></td>
          </tr>
        <?php } ?>
      </table>
    </div>
  <?php } ?>
<?php } ?>