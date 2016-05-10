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
      <div class="h3 uppercase half-m mobile-m0 mobile-toggler--caption">Характеристики</div>

      <div class="mobile-toggler--body">
        <div class="group normal-m">
          <?php foreach(Arr::divide($parameters, 2) as $i => $part) { ?>
          <div class="<?php echo $i == 0 ? 'l' : 'r'?>-main">
            <table class="params-table">
              <?php foreach($part as $parameter) { ?>
              <tr>
                <th><?php echo $parameter->name?>:</th>
                <td><?php echo $parameter->value?></td>
              </tr>
              <?php } ?>
            </table>
          </div>
          <?php } ?>
        </div>

        <div class="text-center">
          <a href="" class="btn gray-contour-btn h36btn p15btn s15 light js-card-params-toggler">Все характеристики</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>