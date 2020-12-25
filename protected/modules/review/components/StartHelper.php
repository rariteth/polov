<?php

namespace argilla\modules\review\components;

class StartHelper
{
  static function startClassResolve($numberStar, $rating, $cssClassFull = '', $cssClassHalf = '', $cssClassEmpty = '', $maxRating = 5): string
  {
    if( $numberStar <= $rating )
      return $cssClassFull;

    $diff = $numberStar - $rating;
    if( $diff <= 0.5 )
      return $cssClassHalf;

    return $cssClassEmpty;
  }
}