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