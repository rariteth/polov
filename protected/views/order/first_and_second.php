<?php
/**
 * @var OrderController $this
 * @var FOrderForm $form
 * @var array $_data_
 */
?>

<?php $this->basket->ui->ajaxUpdate('ajax-block-price');?>

<div class="order-page">
  <div class="wide-wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="caption order-page__caption">
      <?php echo Yii::app()->meta->setHeader('Ваша <span class="bb">Корзина</span>')?>
    </h1>

    <div class="order-page__layout">
      <section class="order-page__content">

        <?php
        // ================Start basket wrapper==================
        echo CHtml::openTag('div', array('id' => $this::CLASS_WRAPPER))
        ?>

        <?php
        $this->widget('FListView', [
          'tagName' => null,
          'itemView' => 'products/_product_block',
          'template' => $this->renderPartial('products/_products', $_data_, true),
          'dataProvider'=> new FArrayDataProvider($this->basket->collection, array('pagination' => false)),
        ]);
        ?>

        <?php
        // ================End basket wrapper==================
        echo CHtml::closeTag('div');
        ?>

        <div class="order-page__form-section">
          <div class="caption">Оформить <span class="bb">заказ</span></div>

          <?php echo $form->renderBegin()?>

            <fieldset class="order-form__fieldset order-form__fieldset--user-data">
              <legend class="order-form__fieldset-caption">
                Информация <span class="bb">о Вас*</span>
              </legend>
              <?php foreach(array('name', 'phone', 'email') as $element) {?>
                <?php echo $form->renderElement($element);?>
              <?php }?>
            </fieldset>

            <fieldset class="order-form__fieldset">
              <legend class="order-form__fieldset-caption">
                Оплата и <span class="bb">доставка*</span>
              </legend>
              <div class="form-group">

                <div class="form-row">
                  <div class="form-label">
                    <label>Какой способ доставки Вам удобнее?</label>
                  </div>
                  <?php echo $form->getDeliveryForm()->renderElement('delivery_type_id'); ?>
                </div>

                <div class="form-row">
                  <div class="form-label">
                    <label>Как Вам удобнее оплатить заказ?</label>
                  </div>
                  <?php echo $form->getPaymentForm()->renderElement('payment_type_id'); ?>
                </div>

              </div>


              <div class="form-row js-delivery-city-block">
                <div class="form-label">
                  <label>Куда нам привезти Ваш заказ?</label>
                </div>
                <div class="form-field">
                  <?php echo $form->getDeliveryForm()->renderElement('address'); ?>
                </div>
              </div>
            </fieldset>

            <fieldset class="order-form__fieldset">
              <legend class="order-form__fieldset-caption">
                Ваш комментарий <span class="bb">к заказу</span>
              </legend>
              <div class="form-group">
                <?php echo $form->renderElement('comment'); ?>
              </div>
            </fieldset>

          <?php echo $form->renderButtons()?>

          <?php echo $form->renderEnd()?>

        </div>
      </section>

      <aside class="order-page__aside js-order-aside">
        <div class="order-page__aside-content" id="ajax-block-price">
          <div class="order-page__aside-caption">Стоимость товаров</div>
          <div class="order-page__aside-discount">
            Ваша скидка -20%
          </div>
          <div class="order-page__aside-discount">
            Скидка 404 -20%
          </div>
          <div class="order-page__aside-price">
            <?php echo PriceHelper::price($this->basket->getSum(), ' <span class="currency"><span>руб.</span></span>');?>
          </div>
          <div class="order-page__aside-total">
            <div class="order-page__aside-subcaption">Итог</div>
            <div class="order-page__aside-total-price">
              <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency"><span>руб.</span></span>')?>
            </div>
          </div>
        </div>
        <button class="order-page__submit" onclick="$('.js-form-submit-button').click()">
          Оформить заказ
        </button>
      </aside>
    </div>

  </div>
</div>

<?php $this->renderPartial('_form_script', $_data_);?>