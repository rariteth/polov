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

      <?php /*
      <div class="normal-m model-years">
        Модельные года:
        <a href="">2016</a>
        <a href="">2015</a>
        <a href="">2014</a>
        <a href="">2013</a>
        <a href="">2012</a>
        <a href="">Архивные года</a>
      </div>
      */ ?>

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