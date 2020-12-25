<?php
/**
 * @var float $rating
 * @var string $cssClass
 */
use \argilla\modules\review\components\StartHelper;
$maxRating = 5;
$cssStarFull = 'star--full';
$cssStarHalf = 'star--half';
$cssStarEmpty = '';
?>
<?php if($rating) {?>
  <div class="<?php echo !empty($cssClass) ? $cssClass : '';?>">
    <?php foreach(range(1, $maxRating) as $number) {?>
      <div class="star <?php echo StartHelper::startClassResolve($number, $rating, $cssStarFull, $cssStarHalf, $cssStarEmpty, $maxRating)?>"></div>
    <?php }?>
  </div>
<?php }?>