<?php
/**
 * @var FController $this
 */
?>
<aside class="profile-aside">
  <div class="profile-bonuses">
    <div class="s13 m15">Бонусные баллы</div>
    <div class="profile-bonuses--icon"></div>
    <div class="profile-bonuses--caption">Общее количество бонусов:</div>
    <div class="profile-bonuses--value"><?php echo Yii::app()->user->profile->score ?></div>
    <div class="s13 m15">Бонусами можно оплачивать покупки</div>
    <a href="<?php echo $this->createUrl('info/index', ['url' => 'bonus']);?>" class="profile-bonuses--link">Подробнее</a>
  </div>

  <?php /*
  <ul class="profile-bonuses-hint">
    <li class="bonus-icon">Оставьте отзыв на продукт из нашего каталога и получите <span class="medium">100 бонусов</span></li>
    <li><span class="medium">Получите с каждой покупки 10% в виде бонусов</span></li>
    <li>Воспользуйтесь срочной поставкой и получите <span class="medium">300 бонусов на следующую покупку</span></li>
  </ul>
 */?>
</aside>