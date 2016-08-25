<?php
/**
 * @var Product $model
 */
 ?>

<?php if( $parameters ) { ?>
  <?php if( !empty($model->content) ) { ?>
    <div class="wrapper not-mobile">
      <hr />
    </div>
  <?php } ?>

<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="params">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <div class="h2 bb extended-m mobile-m0 mobile-toggler--caption">Характеристики</div>

      <?php if( $yearList = $model->getAssociationYearList() ) {?>
        <div class="normal-m model-years">
          Модельные года:
          <?php foreach($yearList as $year => $url) {?>
            <a href="<?php echo $url;?>"><?php echo $year;?></a>
          <?php }?>
        </div>
      <?php }?>

      <div class="mobile-toggler--body">
        <div class="params-container normal-m">
          <?php if( $subgroupList = $model->getSubgroupList($parameters) ) {?>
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
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>