<?php
/**
 * @var FForm $form
 * @var UserProfileController $this
 * @var array $_data_
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <div class="group">
    <section class="profile-page">
      <div class="profile-header">
        <h1 class="h1 light m15"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
        <?php $this->renderPartial('_menu', $_data_)?>
      </div>
    </section>
  </div>

  <div class="group m30">
    <section class="profile-page">
      <div class="h3 bb uppercase m15">Личные данные</div>
      <?php echo $form; ?>
    </section>

    <?php /*
    <aside class="profile-aside">
      <div class="profile-bonuses">
        <div class="profile-bonuses--icon"></div>
        <div class="profile-bonuses--caption">Общее количество бонусных баллов</div>
        <div class="profile-bonuses--text">
          Вы можете оплатить бонусами<br>
          от 20 до 40 % покупки
        </div>
        <div class="profile-bonuses--value">660</div>
        <a href="" class="profile-bonuses--link">Подробнее</a>
      </div>

      <ul class="profile-bonuses-hint">
        <li class="bonus-icon">Оставьте отзыв на продукт из нашего каталога и получите <span class="medium">100 бонусов</span></li>
        <li><span class="medium">Получите с каждой покупки 10% в виде бонусов</span></li>
        <li>Воспользуйтесь срочной поставкой и получите <span class="medium">300 бонусов на следующую покупку</span></li>
      </ul>
    </aside>
    */ ?>
  </div>
</div>