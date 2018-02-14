<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoParameter');

class WineHelper
{
  const SUGAR_PARAMETER_KEY = 'sugar';

  const GRAPES_PARAMETER_KEY = 'grapes';

  const GRAPES_WITH_PERCENT_PARAMETER_KEY = 'grapesWithPercent';

  const BRAND_PARAMETER_KEY = 'brand';

  const MAIN_WAREHOUSE_ID = 1;

  private static $ratingList;

  public static function hideCategory(Product $product)
  {
    if( empty($product->category) )
      return true;

    if( $brand = $product->getParameterByKey(self::BRAND_PARAMETER_KEY) )
    {
      if( preg_replace("/\s\s+/", ' ', $product->category->name) == preg_replace("/\s\s+/", ' ', $brand->value) )
        return true;
    }

    return false;
  }

  public static function createFilterParamUrl(Product $product, ProductParameterName $param)
  {
    if( !($param instanceof ProductParameterName) )
      throw new RuntimeException('WineHelper::createFilterParamUrl используется только для ProductParameterName');

    if( $param->key == self::GRAPES_WITH_PERCENT_PARAMETER_KEY )
    {
      if( $grapesParameter = $product->getParameterByKey(self::GRAPES_PARAMETER_KEY) )
      {
        return self::getKindOfGrapesUrls($product, $param, $grapesParameter);
      }
    }

    if( !$param->selection )
      return $param->value;

    $request = Yii::app()->request;
    $route = Yii::app()->createUrl('product/section', ['section' => $product->section->url]);

    $urls = [];
    foreach($param->getValues() as $value)
    {
      $urls[] = CHtml::link($value->name, $request->getFilterUrl([$param->id => $value->id], $route));
    }

    return implode('<span class="product--param-separator">,</span>', $urls);
  }

  /**
   * @param Product $product
   * @param ProductParameterName $param
   *
   * @return string
   */
  public static function createFilterUrl(Product $product, $param)
  {
    if( $param instanceof ProductParameterName )
      throw new RuntimeException('Для ProductParameterName нужно использовать WineHelper::createFilterParamUrl');

    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;
    $route = Yii::app()->createUrl('product/section', ['section' => $product->section->url]);

    return $request->getFilterUrl([AssignmentHelper::modelToField(get_class($param)) => $param->id], $route);
  }

  public static function getKindOfGrapesUrls(Product $product, $param, $grapesParameter)
  {
    $request = Yii::app()->request;
    $route = Yii::app()->createUrl('product/section', ['section' => $product->section->url]);

    $grapeUrls = [];
    foreach($grapesParameter->getValues() as $value)
    {
      $name = self::clearVariantName($value->name);
      $grapeUrls[$name] = $request->getFilterUrl([$grapesParameter->id => $value->id], $route);
    }

    $urls = [];
    foreach($param->getValues() as $value)
    {
      $name = self::clearVariantName($value->name);
      if( $url = Arr::get($grapeUrls, $name) )
      {
        if( preg_match('/([^\d]+)(\d+\%)/', $value->name, $matches) )
          $urls[] = CHtml::link($matches[1], $url).'<span class="product--param-separator">'.$matches[2].'</span>';
        else
          $urls[] = CHtml::link($value->name, $url);
      }
    }

    return implode(', ', $urls);
  }

  public static function getRegionUrl(Product $product)
  {
    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;
    $route = Yii::app()->createUrl('product/section', ['section' => $product->section->url]);

    $urls = [];
    $urlParamsList = [];
    foreach(self::getRegionList($product) as $element)
    {
      $urlParamsList[AssignmentHelper::modelToField(get_class($element))] = $element->id;
      $urls[] = CHtml::link($element->name, $request->getFilterUrl($urlParamsList, $route));
    }

    return implode('<span class="product--param-separator">,</span> ', $urls);
  }

  public static function getRegionList(Product $product)
  {
    $region = [];

    if( !empty($product->country) )
      $region[] = $product->country;

    if( !empty($product->region) )
      $region[] = $product->region;

    if( !empty($product->district) )
      $region[] = $product->district;

    return $region;
  }

  public static function getBasketSumWithoutDiscount()
  {
    /**
     * @var \argilla\basket\traits\PriceTrait $item
     */
    $sum = 0;
    foreach(Yii::app()->controller->basket->collection as $item)
    {
      $price = $item->hasDiscount() ? $item->getPriceOld() : $item->getPrice();
      $sum += $price * $item->collectionAmount;
    }

    return $sum;
  }

  public static function getRatingCritics(Product $product)
  {
    $rating = [];

    if( $ratingParameter = $product->getParameterByKey('rating') )
    {
      foreach($ratingParameter->values as $value)
      {
        if( !preg_match('/([\w\-\&]+)_(.+)/', $value, $matches) )
          continue;

        $ratingId = Arr::get(self::getRatingList(), $matches[1], '');
        $rating[] = [
          'name' => $matches[1],
          'value' => $matches[2],
          'url' => !empty($ratingId) ? Yii::app()->createUrl('product/ratingHint', ['id' => $ratingId]) : ''
        ];
      }
    }

    return $rating;
  }

  public static function renderRatingCritics(array $data)
  {
    $url = '';
    $text = $data['name'].' '.$data['value'];
    $htmlOptions = ['class' => 'tag'];

    if( !empty($data['url']) )
    {
      $url = '#tags-popup';
      $htmlOptions['data-ajax-url'] = $data['url'];
      $htmlOptions['data-ajax-params'] = '';
      $htmlOptions['class'] = 'tag js-ajax-overlay';
    }

    echo CHtml::link($text, $url, $htmlOptions);
  }

  /**
   * css: polusladkoe, sladkoe, suhoe, polusuhoe
   *
   * @param Product $product
   *
   * @return string
   */
  public static function getSugarIcon(Product $product)
  {
    if( !$sugarParameter = $product->getParameterByKey(self::SUGAR_PARAMETER_KEY) )
      return '';

    $htmlOptions = [
      'class' => 'icon sugar '.$sugarParameter->getVariant()->notice,
      'data-tooltip' => $sugarParameter->value
    ];

    return CHtml::tag('span', $htmlOptions, '');
  }

  public static function getCountryIcon(Product $product)
  {
    if( empty($product->country) || empty($product->country->img) )
      return '';

    $htmlOptions = [
      'class' => 'icon flag',
      'style' => 'background-image: url('.$product->country->image.')',
      'data-tooltip' => $product->country->name
    ];

    return CHtml::tag('span', $htmlOptions, '');
  }

  /**
   * <span class="icon wine-color red-color" data-tooltip="Красное"></span>
   * css class: red-color, pink-color, white-color
   *
   * @param Product $product
   *
   * @return string
   */
  public static function getColorIcon(Product $product)
  {
    if( empty($product->type) || empty($product->type->img) )
      return '';

    $htmlOptions = [
      'class' => 'icon wine-color',
      'style' => 'background-image: url('.$product->type->image.')',
      'data-tooltip' => $product->type->name
    ];

    return CHtml::tag('span', $htmlOptions, '');
  }

  public static function fastOrderButton(Product $model)
  {
    echo Yii::app()->controller->basket->ui->getFastOrderUI()->button($model, 'Требуется консультация', array('class' => 'product-card--fast-order-link'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name,
      'rating' => PriceHelper::isNotEmpty($model->rating) ? '<div class="product--rating">'.$model->rating.'</div>' : '',
      'articul' => !empty($model->getCode()) ? '<div class="product--article">'.$model->getCode().'</div>' : '',
    ));
  }

  public static function requestOrderButton(Product $model)
  {
    echo Yii::app()->controller->basket->ui->getRequestUI()->button($model, 'Оставить заявку', array('class' => 'product--buy-btn avail-not'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name,
      'rating' => PriceHelper::isNotEmpty($model->rating) ? '<div class="product--rating">'.$model->rating.'</div>' : '',
      'articul' => !empty($model->getCode()) ? '<div class="product--article">'.$model->getCode().'</div>' : '',
    ));
  }

  public static function getColorClass($id)
  {
    $iconClasses = [
      1 => 'color-3',
      2 => 'color-1',
      3 => 'color-2',
      20 => 'color-3',
      21 => 'color-2',
      22 => 'color-1',
    ];

    return Arr::get($iconClasses, $id, '');
  }

  /**
   * @param $label
   * @param $items
   * @param string $class
   *
   * @return string
   */
  public static function createSubmenu($label, $items, $class = '')
  {
    if( empty($items) )
      return '';

    $blockClass = 'menu--group';
    if( !empty($class) )
      $blockClass .= ' '.$class;

    $menu = '<li class="'.$blockClass.'"><span class="menu-group--caption">'.$label.'</span><ul>';
    foreach($items as $key => $item)
    {
      $menu .= CHtml::tag('li', ['class' => $item->getCssClass()], '<a href="'.CHtml::normalizeUrl($item['url']).'">'.$item['label'].'</a>');
    }

    $menu .= '</ul></li>';

    return $menu;
  }

  public static function calcScore($price, $scorePercent, $amount = 1)
  {
    return PriceHelper::calcPercent($price, $scorePercent) * $amount;
  }

  public static function calcBasketScore(\argilla\collection\FBasket $basket)
  {
    $score = 0;
    foreach($basket->getCollection() as $product)
    {
      $score += $product->getScore() * $product->collectionAmount;
    }

    return $score;
  }

  public static function score($score, $template = '{plus}{score} {name}')
  {
    if( empty($score) )
      return '';

    return ViewHelper::replace($template, [
      'plus' => '+',
      'score' => $score,
      'name' => Utils::plural($score, 'балл,балла,баллов')
    ],
      true
    );
  }

  private static function getRatingList()
  {
    if( is_null(self::$ratingList) )
    {
      self::$ratingList = Rating::listData('sysname', 'id');
    }

    return self::$ratingList;
  }

  private static function clearVariantName($name)
  {
    $name = preg_replace('/\d+\s?\%/', '', $name);
    $name = preg_replace('/\s*/', '', $name);

    return mb_strtolower($name);
  }
}