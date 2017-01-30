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
        <?php echo CHtml::checkBox('subscribe', Yii::app()->user->getData()->subscribed, ['class' => 'js-subscribe-toggle']);?>
      </label>
    </div>

    Мы не передаем ваши данные третьим лицам
    <script language="JavaScript">
      document.addEventListener('DOMContentLoaded', function() {
        $(function() {
          var subscribeToggleUrl = '<?php echo $this->createUrl('user/subscribe')?>';
          $('.js-subscribe-toggle').on('click', function() {
            var data = {};
            if( $(this).prop('checked') )
              data['value'] = 1;
            else
              data['value'] = 0;

             $.mouseLoader(true);
             $.post(subscribeToggleUrl, data, function(response) {
               $.mouseLoader(false);
             });
          });
        });
      });
    </script>
  </div>
</aside>