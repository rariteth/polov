<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>
<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="info-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
  </div>

  <?php echo $model->content?>
</div>

<div class="info-page--form">
  <div class="bookmarks-page--caption">
    <div class="h1">Напишите нам</div>
  </div>
  <div class="wrapper wrapper_small">
    <div class="bookmarks-page--form-container">
      <form class="form one-column-form feedback-form" action="/" method="post">
        <div class="form-row">
          <div class="form-field">
            <input class="inp" type="text" placeholder="Ваше имя" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input class="inp" type="text" placeholder="Email или телефон" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <textarea class="textarea" rows="4" placeholder="Текст сообщения"></textarea>
          </div>
        </div>
        <div class="form-submit">
          <button class="submit-button">Отправить</button>
        </div>
      </form>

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
