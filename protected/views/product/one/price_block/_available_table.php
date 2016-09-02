<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<?php if( $model->getUserRemainderList() ) { ?>
  <div class="normal-m s14">
    <div class="popup availability-popup" id="availability-popup">
      <span class="popup--close js-popup-close"></span>

      <div class="popup--caption">
        Наличие <span class="uppercase"><?php echo $model->getHeader();?></span> в магазинах Sportiv
      </div>

      <table class="availability-table">
        <tr class="product-card--sizes">
          <th></th>
          <?php foreach($model->getUserRemainderList()->getOffers() as $offer) {?>
            <th>
              <?php echo $offer->getShortName();?>
              <?php /*
                      <span class="size" data-name="18.5 (173 - 181)" data-id="169504" data-type="product_offer"><span class="bb">18.5 <span class="nn s12">(рост 173 - 181)</span></span></span>
                    */?>
            </th>
          <?php }?>
        </tr>
        <?php foreach($model->getUserRemainderList()->getWarehouses() as $warehouse) {?>
          <tr>
            <td class="shop-name eshop">
              <?php echo $warehouse->getSiteName();?>
            </td>
            <?php foreach($model->getUserRemainderList()->getOffers() as $offer) {?>
              <td><?php if( $model->getUserRemainderList()->isAvailable($warehouse, $offer) ) {?><span class="avail"></span><?php }?></td>
            <?php }?>
          </tr>
        <?php }?>
      </table>
    </div>
  </div>

  <script type="text/javascript">
    //<![CDATA[
    document.addEventListener('DOMContentLoaded', function() {
      $(function () {
        $('.availability-popup').on('click', '.avail', function() {
          $.overlayLoader(false, $(this).closest('.popup'));
        });
      });
    });
    //]]>
  </script>
<?php  }?>
