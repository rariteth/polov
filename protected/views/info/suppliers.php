<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var InfoController $this
 * @var Info $model
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<?php /*
  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="text-container m20">
    <?php echo $model->content?>
  </div>
*/ ?>

<div class="partners-page suppliers">

  <div class="partners-page--top">
    <div class="wrapper wide">
      В связи с расширением региональной сети приглашаем к&nbsp;сотрудничеству<br> поставщиков и импортеров
    </div>
  </div>

  <div class="partners-page--section-1">
    <div class="wrapper info-text-container">
      <div class="info--caption">Все сегменты<br> алкогольной продукции</div>
      Все сегменты алкогольной продукции:<br>
      Вино, Шампанское, Пиво, Коньяк, Виски, Ликер, Арманьяк, Водка, Ром, Джин, Саке, Сидр, Кальвадос, Шнапс, Бренди, Аперитив, Кашаса, Абсент, Текила, Ром, Граппа
    </div>
  </div>

  <div class="partners-page--section-2">
    <div class="wrapper info-text-container">
      <div class="info--caption">Сопутствующие категории</div>
      Сыры, Соки, Деликатесы,<br> Шоколад, Вода, Штопоры,<br> Бокалы, Аксессуары
    </div>
  </div>

  <div class="partners-page--section-3">
    <div class="wrapper info-text-container">
      <div class="info--caption">География &mdash;<br> вся Россия</div>
      вся Россия от Калининграда<br> до Владивостока
    </div>
  </div>

  <div class="partners-page--form-section">
    <div class="wrapper">
      <?php $this->renderPartial('/form/_supplier', ['model' => new FormPartner()]) ?>
    </div>
  </div>

</div>
