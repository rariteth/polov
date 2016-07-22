<?php
/**
 * @var OrderController $this
 * @var array $_data_
 */
?>
<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderOverride('_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase"><?php echo Yii::app()->meta->setHeader('Корзина')?></h1>
</div>

<div class="relative">
  <div class="light-gray-body basket-first-step relative">
    <div class="wrapper">
      <div class="basket-left-col">
        <div class="normal-m">
          <?php
            $this->widget('FListView', array(
              'tagName' => null,
              'itemView' => 'products/_product_block',
              'template' => $this->renderPartial('products/_products', $_data_, true),
              'dataProvider'=> new FArrayDataProvider($this->basket, array('pagination' => false)),
            ));
          ?>
        </div>

        <?php //$this->renderPartial('first_step_elements/_gifts', $_data_);?>
      </div>
    </div>
  </div>


  <div class="basket-right-panel-wrapper js-basket-right">
    <div class="wrapper relative">
      <div class="basket-right-panel">
        <div class="h1 uppercase half-m">Итого:</div>

        <table class="normal-m">
          <tr>
            <td>Стоимость:</td>
            <td class="dark-gray"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
          </tr>
<?php /*
          <tr>
            <td>Скидка:</td>
            <td class="green">10 500 руб.</td>
          </tr>
 */?>
          <?php /*
          <tr>
            <td>Доставка:</td>
            <td>500 руб.</td>
          </tr>

          <tr>
            <td>Заказ:</td>
            <td class="price">360 000 руб.</td>
          </tr>

          <tr>
            <td>Подарки!</td>
            <td>на сумму 500 руб.</td>
          </tr>
 */?>
        </table>

        <?php /*
        <div class="text-center">
          <a href="<?php echo $this->getCurrentUrl()?>#button-block" class="btn green-btn h33btn p12btn uppercase s19 medium">Оформить заказ</a>
        </div>
        */?>
      </div>
    </div>
  </div>
</div>