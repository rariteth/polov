<?php
/**
 * @var Product $model
 */
 ?>

<?php if( $parameters ) { ?>
<div class="wrapper not-mobile">
  <hr />
</div>

<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="params">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <div class="h3 uppercase extended-m mobile-m0 mobile-toggler--caption">Характеристики</div>

      <div class="mobile-toggler--body">
        <div class="params-container normal-m">
          <div class="params-section">
            <div class="s27 light half-m">Общие характеристики</div>
            <table class="params-table normal-m" id="card-params">
              <?php foreach($parameters as $parameter) { ?>
              <tr>
                <th><?php echo $parameter->name?>:</th>
                <td><?php echo $parameter->value?></td>
              </tr>
              <?php } ?>
            </table>
          </div>


          <div class="params-section">
            <div class="s27 light half-m">Параметры продукта</div>
            <table class="params-table normal-m" id="card-params">

              <?php $go = false;?>
              <?php foreach($model->metaData->columns as $column => $columnData) { ?>
                <?php if( $column == '_delimiter_' ) $go = true;?>

                <?php if( !$go && !in_array($column, array('name_full', 'name_1c', 'name_market', 'model'))) continue?>
              <tr>
                <th><?php echo $column?>:</th>
                <td><?php echo $model->{$column}?></td>
              </tr>

              <?php } ?>
            </table>
          </div>

<?php /*
          <div class="params-section">
            <div class="s27 light half-m">Колеса</div>
            <table class="params-table normal-m" id="card-params">
              <?php foreach($parameters as $parameter) { ?>
              <tr>
                <th><?php echo $parameter->name?>:</th>
                <td><?php echo $parameter->value?></td>
              </tr>
              <?php } ?>
            </table>
          </div>

 */?>
        </div>

        <?php /* if ( sizeof($parameters) > 5 ) { ?>
          <div class="text-center not-mobile">
            <a href="#card-params" class="btn gray-contour-btn h36btn p15btn s15 light js-card-params-toggler">Все характеристики</a>
          </div>
        <?php } */ ?>
      </div>
    </div>
  </div>
</section>
<?php } ?>