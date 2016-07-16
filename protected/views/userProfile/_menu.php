<?php
/**
 * @var UserProfileController $this
 */
?>
<aside class="left-aside">
  <div class="menu vertical-menu profile-menu normal-m">
    <?php $this->widget('FMenu', array(
      'items' => $this->getMenu(),
      'encodeLabel' => false,
      'hideEmptyItems' => false,
      'activateParents' => true
    ))?>
  </div>

  <div class="normal-m">
    <a href="<?php echo $this->createUrl('user/logout')?>" class="btn dark-gray-btn h33btn p12btn exit-btn s14 uppercase">Выход</a>
  </div>

  <div class="subscribe-block">
    <div class="normal-m">
      <label class="checkbox">
        Подписаться на новости, скидки, акции
        <input type="checkbox" />
      </label>
    </div>

    Мы не передаем ваши данные третьим лицам
  </div>
</aside>