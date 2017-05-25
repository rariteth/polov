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

  private static $ratingList;

  public static function createFilterParamUrl(Product $product, ProductParameterName $param)
  {
    if( !($param instanceof ProductParameterName) )
      throw new RuntimeException('WineHelper::createFilterParamUrl используется только для ProductParameterName');

    if( !$param->selection )
      return $param->value;

    $request = Yii::app()->request;
    $route = Yii::app()->createUrl('product/section', ['section' => $product->section->url]);

    $urls = [];
    foreach($param->getValues() as $value)
    {
      $urls[] = CHtml::link($value->name, $request->getFilterUrl([$param->id => $value->id], $route));
    }

    return implode(', ', $urls);
  }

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
      'class' => 'icon sugar '.$sugarParameter->variant->notice,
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
    echo Yii::app()->controller->basket->ui->getFastOrderUI()->button($model, 'Заявка в 1 клик', array('class' => 'product-card--fast-order-link'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name,
      'rating' => PriceHelper::isNotEmpty($model->rating) ? '<div class="product--rating">'.$model->rating.'</div>' : '',
      'articul' => !empty($model->getArticul()) ? '<div class="product--article">'.$model->getArticul().'</div>' : '',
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
      'articul' => !empty($model->getArticul()) ? '<div class="product--article">'.$model->getArticul().'</div>' : '',
    ));
  }

  public static function getVineSubmenu($typeMenu = [], $priceMenu = [], $sugarMenu = [], $eventsMenu = [])
  {
    $menu = '<div class="dropdown-wrapper"><ul class="dropdown double-dropdown">';

    $menu .= '<li class="menu--filters column-group-menu"><ul>';

    $menu .= '<li class="menu--column"><ul>';
    $menu .= self::createSubmenuColor('Цвет', $typeMenu);
    $menu .= self::createSubmenu('Содержание сахара', $sugarMenu);
    $menu .= '</ul></li>';

    $menu .= '<li class="menu--column"><ul>';
    $menu .= self::createSubmenu('Цена', $priceMenu);
    $menu .= self::createSubmenu('По событиям', $eventsMenu);
    $menu .= '</ul></li>';

    $menu .= '</ul></li>';

    $menu .= '<li class="menu--body column-group-menu"><ul>';

    /*    $menu .= '<li class="menu--column">
                <ul>
                  <li class="menu--group countries-group">
                    <a href="#" class="menu-group--caption">Страны</a>
                    <ul>
                      <li class="flag-au"><a href="#">Австралия <span class="counter">1441</span></a></li>
                      <li class="flag-de"><a href="#">Германия <span class="counter">655</span></a></li>
                      <li class="flag-ge"><a href="#">Грузия <span class="counter">420</span></a></li>
                      <li class="flag-es"><a href="#">Испания <span class="counter">4080</span></a></li>
                      <li class="flag-it"><a href="#">Италия <span class="counter">16848</span></a></li>
                      <li class="flag-fr"><a href="#">Франция <span class="counter">18025</span></a></li>
                      <li class="flag-cl"><a href="#">Чили <span class="counter">2683</span></a></li>
                      <li class="flag-za"><a href="#">ЮАР <span class="counter">1012</span></a></li>
                      <li class="all"><a href="#">ВСЕ</a></li>
                    </ul>
                  </li>
                </ul>
              </li>';

    $menu .= '<li class="menu--column">
                <ul>
                  <li class="menu--group">
                    <a href="#" class="menu-group--caption">Популярное вино</a>
                    <ul>
                      <li><a href="#">Кьянти</a></li>
                      <li><a href="#">Бордо</a></li>
                      <li><a href="#">Просекко</a></li>
                      <li><a href="#">Риоха</a></li>
                      <li><a href="#">Шабли</a></li>
                      <li><a href="#">Бургундия</a></li>
                      <li><a href="#">Тоскана</a></li>
                      <li><a href="#">ВСЕ</a></li>
                    </ul>
                  </li>

                  <li class="menu--group extra-menu-group">
                    <ul>
                      <li><a href="#">Вино в подарочной коробке</a></li>
                      <li><a href="#">Винные наборы</a></li>
                    </ul>
                  </li>
                </ul>
              </li>';*/

    $menu .= Yii::app()->controller->renderPartial('/_wine_day_menu', null, true);

    $menu .= '</ul></li>';
    $menu .= '</ul></div>';

    return $menu;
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

  private static function createSubmenuColor($label, $items)
  {
    if( empty($items) )
      return '';

    $iconClasses = [
      1 => 'menu--white-wine',
      2 => 'menu--red-wine',
      3 => 'menu--pink-wine',
    ];

    $menu = '<li class="menu--group colors-group"><span class="menu-group--caption">'.$label.'</span><ul>';
    foreach($items as $key => $item)
    {
      $menu .= '<li class="'.Arr::get($iconClasses, $key, '').'"><a href="'.CHtml::normalizeUrl($item['url']).'">'.$item['label'].'</a></li>';
    }

    $menu .= '</ul></li>';

    return $menu;
  }

  private static function createSubmenu($label, $items)
  {
    if( empty($items) )
      return '';

    $menu = '<li class="menu--group"><span class="menu-group--caption">'.$label.'</span><ul>';
    foreach($items as $key => $item)
    {
      $menu .= '<li><a href="'.CHtml::normalizeUrl($item['url']).'">'.$item['label'].'</a></li>';
    }

    $menu .= '</ul></li>';

    return $menu;
  }

  private static function getRatingList()
  {
    if( is_null(self::$ratingList) )
    {
      self::$ratingList = Rating::listData('sysname', 'id');
    }

    return self::$ratingList;
  }
}