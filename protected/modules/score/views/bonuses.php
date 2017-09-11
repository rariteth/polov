<?php
/**
 * @var FForm $form
 * @var ScoreController $this
 * @var array $_data_
 * @var array $score
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <div class="group">
    <section class="profile-page">
      <div class="profile-header">
        <h1 class="h1 light m15"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
        <?php $this->renderPartial('frontend.views.userProfile._menu', $_data_)?>
      </div>
    </section>
  </div>

  <div class="group m30">
    <section class="profile-page">
      <div class="h3 bb uppercase m15">Мои бонусы</div>
      <table class="bonuses-history-table">
        <tr>
          <th>Дата</th>
          <th>Заказ</th>
          <th colspan="2">Статус</th>
          <?php /*
          <th>Стоимость</th>
          <th>Статус</th>
          */?>
          <th>Количество баллов</th>
        </tr>

        <?php foreach($score as $item) {?>
          <tr>
            <td><?php echo ViewHelper::date(DateTime::createFromFormat('Y-m-d H:i:s', $item['date']), '{d} {rusMonthMiddle} / {Y}');?></td>
            <td><?php echo !empty($item['event_data']) ? '№'.$item['event_data'] : '';?></td>
            <td colspan="2"><?php echo $item['description'];?></td>
            <td><?php if($item['score'] > 0) echo '+'?><?php echo $item['score'];?></td>
          </tr>
        <?php }?>
        <?php /*
        <tr>
          <td>18 сен / 2017</td>
          <td>№009347076</td>
          <td>367</td>
          <td>Списано</td>
          <td>- 78</td>
        </tr>
        */?>
      </table>

    </section>
    <?php $this->renderPartial('frontend.views.userProfile._score_block', $_data_)?>
  </div>
</div>