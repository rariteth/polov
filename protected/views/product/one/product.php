<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FArrayDataProvider $publicationsDataProvider
 * @var FArrayDataProvider $viewedProductsDataProvider
 * @var FArrayDataProvider $giftsDataProvider
 * @var array $_data_
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="wrapper">

    <section class="product-card__layout">
      <?php $this->renderPartial('one/_gallery', $_data_)?>

      <?php $this->renderPartial('gift/_gifts', ['dataProvider' => $giftsDataProvider])?>

      <div class="product-card__main">
        <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Нет в наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
          </div>
        <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <?php //$this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php } else { ?>
          <div class="product-card__availability product-card__availability--avail only-small-handheld">
            В наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
          </div>
        <?php }?>
        <div class="product-card__main-header">
          <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Нет в наличии
              <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
            </div>
          <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <?php //$this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
            </div>
          <?php } else { ?>
            <div class="product-card__availability product-card__availability--avail not-small-handheld">
              В наличии
              <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
            </div>
          <?php }?>
          <div class="product-card__actions">
            <?php echo $this->favorite->ui->buttonAdd($model, '<i class="icon">'.file_get_contents(dirname(__DIR__, 4) . '/i/favorite-icon-lines.svg').'</i>В избранное', array('class' => 'item item--favorite'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
            <?php echo $this->compare->ui->buttonAdd($model, '<i class="icon">'.file_get_contents(dirname(__DIR__, 4) . '/i/compare-icon-lines.svg').'</i>Сравнить', array('class' => 'item item--compare'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
          </div>

          <?php if( $model->category &&  $model->category->image ) {?>
            <a class="product-card__producer" href="<?php echo $model->category->getUrl();?>">
              <img src="<?php echo $model->category->image->pre;?>" alt="">
            </a>
          <?php }?>
        </div>
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card__caption subcaption'))?>
        <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
        <div class="product-card__article">Артикул: <?php echo $model->getArticul(); ?></div>
        <?php $this->renderPartial('one/_commerce', $_data_);?>
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCardWithFilterLinks(), 'model' => $model))?>
      </div>
    </section>

    <section class="tabs tabs--default tabs--mobile-spoilers card-tabs js-tabs">

      <ul class="tabs-nav">
        <?php if( $description = $model->content ) {?>
          <li><a href="#description">Описание</a></li>
        <?php }?>
        <?php if( $publicationsDataProvider->itemCount ) {?>
          <li><a href="#articles">Статьи</a></li>
        <?php }?>
        <li><a href="#delivery">Доставка</a></li>
        <li><a href="#payment">Оплата</a></li>
        <li><a href="#laying">Укладка</a></li>
        <li><a href="#warranty">Гарантии</a></li>
        <li><a href="#reviews">Отзывы <span>(12)</span></a></li>
      </ul>

      <div class="tabs-content">

        <?php if( $description ) {?>
        <div class="tabs-panel mobile-spoiler js-spoiler" id="description">
          <div class="mobile-spoiler__header js-toggle-spoiler">Описание<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php if( $model->section ) {?>
              <?php if( $manuals = $model->section->getAssociationForMe(\argilla\modules\news\models\News::class)->getModels(new CDbCriteria(['condition' => 't.visible = 1'])) ) {?>
                <?php foreach($manuals as $manual) {?>
                  <a class="product-card__instruction-link" href="<?php echo $manual->getUrl();?>"><i class="icon"></i>Инструкции по укладке</a>
                  <?php }?>
              <?php }?>
            <?php }?>
            <div class="text-container">
              <?php echo $description;?>
            </div>
          </div>
        </div>
        <?php }?>

        <?php if( $publicationsDataProvider->itemCount ) {?>
        <div class="tabs-panel mobile-spoiler js-spoiler" id="articles">
          <div class="mobile-spoiler__header js-toggle-spoiler">Статьи<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php
            /**
             * @var FListView $listView
             */
            $listView = $this->widget('FListView', array(
              'id' => 'product_list',
              'dataProvider' => $publicationsDataProvider,
              'itemsTagName' => null,
              'pagerContainerTag' => null,
              'itemView' => '/news/_view',
              'template' => '{items}',
              'htmlOptions' => array('class' => 'news-list news-list--scroll js-mobile-news-slider'),
              'enableHistory' => true,
              'ajaxType' => 'POST',
            )); ?>
          </div>
        </div>
        <?php }?>

        <div class="tabs-panel delivery-tab mobile-spoiler js-spoiler" id="delivery">
          <div class="mobile-spoiler__header js-toggle-spoiler">Доставка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">

              <?php $deliveryText = !empty($model->section) && !empty($model->section->delivery) ? $model->section->delivery : $this->textTemplateRegister('card-delivery', '//default/product/card/delivery', [])?>
              <?php echo $deliveryText;?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="payment">
          <div class="mobile-spoiler__header js-toggle-spoiler">Оплата<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php echo $this->textTemplateRegister('card-payment', '//default/product/card/payment', []);?>
          </div>
        </div>

        <div class="tabs-panel laying-tab mobile-spoiler js-spoiler" id="laying">
          <div class="mobile-spoiler__header js-toggle-spoiler">Укладка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <?php echo $this->textTemplateRegister('card-laying', '//default/product/card/laying', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel warranty-tab mobile-spoiler js-spoiler" id="warranty">
          <div class="mobile-spoiler__header js-toggle-spoiler">Гарантии<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <?php echo $this->textTemplateRegister('card-warranty', '//default/product/card/warranty', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="reviews">
          <div class="mobile-spoiler__header js-toggle-spoiler">Отзывы <span>12</span><i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="product-reviews">
              <div class="product-reviews-form">
                <button class="h3 big product-reviews-form-toggler js-toggle-reviews-form">
                  Оставить отзыв <i class="icon"></i>
                </button>
                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    $('.js-toggle-reviews-form').click(function() {
                      $(this).closest('.product-reviews-form').toggleClass('is-expanded');
                    });
                  });
                </script>
                <form class="form one-column-form" action="/" method="post">
                  <div class="form-row">
                    <div class="form-label">
                      <label>Имя*</label>
                    </div>
                    <div class="form-field">
                      <input class="inp" type="text">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-label">
                      <label>Плюсы</label>
                    </div>
                    <div class="form-field">
                      <input class="inp" type="text">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-label">
                      <label>Минусы</label>
                    </div>
                    <div class="form-field">
                      <input class="inp" type="text">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-label">
                      <label>Ваш комментарий</label>
                    </div>
                    <div class="form-field">
                      <textarea class="textarea" rows="4"></textarea>
                    </div>
                  </div>
                  <div class="form-submit">
                    <input class="submit-button" type="submit" value="Отправить отзыв">
                  </div>
                </form>
              </div>
              <div class="product-reviews-content">
                <div class="product-reviews-caption h3 big">Все отзывы</div>
                <div class="product-reviews-list">
                  <div class="item">
                    <div class="item__header">
                      <div class="item__name">Полов Пол Полыч</div>
                      <div class="item__date">12.12.2021</div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Плюсы</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Минусы</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Комментарий</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="item">
                    <div class="item__header">
                      <div class="item__name">Полов Пол Полыч</div>
                      <div class="item__date">12.12.2021</div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Плюсы</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Минусы</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                    <div class="item__section">
                      <div class="item__section-caption">Комментарий</div>
                      <div class="item__section-text">
                        <p>
                          SPC пол Alpine Floor Гранд Секвойя ECO 11-1 Эвкалипт&nbsp;&mdash; полностью водонепроницаемое напольное покрытие с&nbsp;замковой системой соединения, а&nbsp;также с&nbsp;отличными акустическими и&nbsp;тепловыми свойствами. Замковая каменно-полимерная плитка плитка прочная и&nbsp;жесткая, что позволяет укладывать материал на&nbsp;неровное основание пола.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <button class="product-reviews-more-link">Показать ещё 10 отзывов</button>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>

    <?php if( $similarDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Аналоги</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'dataProvider' => $similarDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php } ?>


    <?php if( $relatedDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Сопутствующие товары</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'dataProvider' => $relatedDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php } ?>

    <?php if( $viewedProductsDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Просмотренные товары</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'dataProvider' => $viewedProductsDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php }?>

  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
