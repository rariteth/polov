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

<section class="product-card--section mobile-toggler js-mobile-toggler" id="params">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <div class="h2 bb extended-m mobile-m0 mobile-toggler--caption">Характеристики</div>

      <div class="mobile-toggler--body">
        <div class="params-container normal-m">
          <?php if( $subgroupList = $model->getSubgroupList($parameters) ) {?>
            <?php if( ViewHelper::isSubgroupEmpty($subgroupList) ) {?>
              <?php $this->renderPartial('one/parameters/_two_columns', ['parameters' => Arr::reset($subgroupList)['items']]);?>
            <?php } else {?>
                <?php $this->renderPartial('one/parameters/_subgroups', ['subgroupList' => $subgroupList]);?>
            <?php }?>
          <?php } ?>
        </div>

        <div class="producer-warning">
          <!--noindex-->
          Производитель имеет право без предварительного уведомления вносить изменения в изделие.
          <!--/noindex-->
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>