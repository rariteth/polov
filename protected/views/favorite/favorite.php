<?php
/**
 * @var FavoriteController$this
 * @var FArrayDataProvider $dataProvider
 */

$isEmpty = ($dataProvider->totalItemCount <= 0);
$header = ($isEmpty ? 'Закладки' : 'Закладки (' . Yii::t('app', '{n} артикул|{n} артикула|{n} артикулов', $dataProvider->totalItemCount) . ')');

$jsReplaceId = 'favorite-list-block';
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
    var res = $(response);
    $('#{$jsReplaceId}').replaceWith(res.find('#{$jsReplaceId}'));
    $('#{$jsReplaceId} .js-checkbox input').trigger('initCheckboxes');
    $('body').trigger('yiiListViewUpdated')
"));

?>

<div class="bookmarks-page">

  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="bookmarks-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($header)?></h1>
  </div>

  <?php
  /**
   * Список товаров
   */
  ?>
  <div class="bookmarks-page--content" id="<?php echo $jsReplaceId ?>">
    <div class="wrapper">
      <?php if( $dataProvider->totalItemCount > 0 ) {?>
        <div class="bookmarks-page--controls">
          <a class="bookmarkd-page--form-link js-scroll-to" data-offset="-10" href="#bookmarks-form-section">Отправить менеджеру</a>
          <?php echo $this->favorite->ui->buttonRemoveAll('<i class="icon"></i>Удалить все закладки', ['class' => 'bookmarks-page--clear-button']) ?>
        </div>
        <?php $this->widget('FListView', [
          'id' => 'favorite-list',
          'itemsCssClass' => 'bookmarks-vitrine',
          'dataProvider' => $dataProvider,
          'sorterTemplate' => '_sorting',
          'itemView' => '/favorite/_product_block',
          /*
          'skin' => ['showRemoveFavorite' => 1],
          'pager' => [
            'class' => 'FLinkPager',
            'maxButtonCount' => 5,
          ]*/
          ]);
        ?>
        <?php } else { ?>
        <div class="text-center m35">
          Вы пока не добавляли товаров в закладки
        </div>
      <?php } ?>

    </div>
  </div>

  <?php
  /**
   * Форма
   */
  ?>
  <?php if( $dataProvider->totalItemCount > 0 ) {?>
  <div id="bookmarks-form-section">
    <div class="bookmarks-page--caption">
      <div class="h1">Запрос менеджеру</div>
    </div>

    <div class="wrapper">
      <div class="bookmarks-page--form-container">
        <?php echo $this->favoritesOrderForm ?>
        <?php /*
        <form class="form one-column-form bookmarks-form" action="/" method="post">
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="text" placeholder="Ваше имя*" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="tel" placeholder="Номер телефона*" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="email" placeholder="Email" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="text" placeholder="Город" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <textarea class="textarea" rows="4" placeholder="Любая дополнительная информация, которую Вы готовы нам сообщить"></textarea>
            </div>
          </div>
          <div class="form-submit">
            <button class="submit-button"><span>Отправить запрос по&nbsp;отмеченным артикулам менеджеру</span></button>
          </div>
        </form>
        */ ?>

        <div class="bookmarks-page--form-description">
          <span>
            Отправьте запрос<br>
            и получите дополнительную скидку!
          </span>
          Наши менеджеры оперативно сообщат о&nbsp;наличии, условия, сроки доставки в Ваш город и индивидуальное предложение, в зависимости от суммы заказа.
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
</div>



<?php /*
<div class="catalogue-page">

  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="catalogue-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Закладки')?></h1>
  </div>

  <div class="catalogue-page--content">
    <div class="wrapper">

      <section id="<?php echo $jsListId?>-block" class="main-section">
          <?php if( $dataProvider->totalItemCount > 0 ) {?>
            <?php $this->widget('FListView', [
              'id' => $jsListId,
              'itemsCssClass' => 'vitrine tile-view',
              'dataProvider' => $dataProvider,
              'sorterTemplate' => '_sorting',
              'itemView' => '/favorite/_product_block',
              'skin' => ['showRemoveFavorite' => 1],
              'pager' => [
                'class' => 'FLinkPager',
                'maxButtonCount' => 5,
              ]]);
            ?>
          <?php } else {?>
            <div class="text-center m35">
              Вы пока не добавляли товаров в закладки
            </div>
          <?php }?>
      </section>

    </div>
  </div>

</div>
*/ ?>

