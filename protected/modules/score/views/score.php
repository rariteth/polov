<?php
/**
 * @var ScoreController $this
 * @var ScoreManager $scoreManager
 * @var array $_data_
 */
?>
<div class="wrapper">
  <div class="breadcrumbs-offset m25">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="uppercase s33 m20"><?php echo Yii::app()->meta->setHeader('Накопление баллов ('.$scoreManager->score($scoreManager->getTotalScore()).' )')?></h1>

  <div class="nofloat m50">
    <?php $this->renderPartial('frontend.views.userProfile._menu', $_data_)?>

    <section id="main" class="personal-page">
      <div class="profile-points-tabs">
        <ul>
          <li><a href="<?php echo $this->getCurrentAbsoluteUrl()?>#tab-1">Ваш текущий баланс: <?php echo $scoreManager->score($scoreManager->getTotalScore());?></a></li>
          <li><a href="<?php echo $this->getCurrentAbsoluteUrl()?>#tab-2">Как начисляются баллы?</a></li>
        </ul>

        <div id="tab-1">
          <div class="tabs-inner">
            <table class="zero points-history-table">
              <tr>
                <th>Операция</th>
                <th>Дата</th>
                <th style="width: 40%">Основание</th>
                <th>Баллы</th>
                <th>Баланс</th>
              </tr>
              <?php foreach($scoreManager->getScoreList() as $score) {?>
                <tr>
                  <?php if( $score->scores >= 0 ) {?>
                    <td><span class="green bb">Приход</span></td>
                  <?php } else {?>
                    <td><span class="red bb">Расход</span></td>
                  <?php }?>
                  <td><?php echo $score->date;?></td>
                  <td><?php echo $score->description;?></td>
                  <?php if( $score->scores >= 0 ) {?>
                    <td><span class="green bb nowrap">+<?php echo $scoreManager->score($score->scores);?></span></td>
                  <?php } else {?>
                    <td><span class="red bb nowrap">-<?php echo $scoreManager->score($score->scores);?></span></td>
                  <?php }?>
                  <td><span class="bb nowrap"><?php echo $scoreManager->score($score->balance);?></span></td>
                </tr>
              <?php }?>
            </table>
          </div>
        </div>

        <div id="tab-2">
          <div class="tabs-inner">
            <?php echo $this->textBlockRegister('Как начисляются баллы');?>
          </div>
        </div>
      </div>
      <script>
        $(function() {
          $('.profile-points-tabs').tabs();
        });
      </script>
    </section>
  </div>
</div>
