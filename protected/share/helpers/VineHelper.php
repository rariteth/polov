<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class VineHelper
{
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

  public static function getParameterRegion(Product $product)
  {
    $region = [];

    if( !empty($product->country) )
      $region[] = $product->country->name;

    if( !empty($product->region) )
      $region[] = $product->region->name;

    if( !empty($product->district) )
      $region[] = $product->district->name;

    return implode(', ', $region);
  }

  public static function getRatingCritics(Product $product)
  {
    $rating = [];

    if( $ratingParameter = $product->getParameterByKey('rating') )
    {
      foreach($ratingParameter->values as $value)
        $rating[] = strtr($value, ['_' => ' ']);
    }

    return $rating;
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
    if( !$sugarParameter = $product->getParameterByKey('sugar') )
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
    echo Yii::app()->controller->basket->ui->buttonFastOrder($model, 'Заявка в 1 клик', array('class' => 'product-card--fast-order-link'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name,
      'rating' => PriceHelper::isNotEmpty($model->rating) ? '<div class="product--rating">'.$model->rating.'</div>' : '',
      'articul' => !empty($model->articul) ? '<div class="product--article">'.$model->articul.'</div>' : '',
    ));
  }

  public static function getVineSubmenu($typeMenu = [])
  {
    $menu = '<div class="dropdown-wrapper">
        <ul class="dropdown double-dropdown">
          <li class="menu--filters column-group-menu">
            <ul>
              <li class="menu--column">
                <ul>';

    $menu .= self::createSubmenu('Цвет', $typeMenu);

    $menu .= '<li class="menu--group">
                    <span class="menu-group--caption">Содержание сахара</span>
                    <ul>
                      <li><a href="#">Сухое</a></li>
                      <li><a href="#">Полусухое</a></li>
                      <li><a href="#">Полусладкое</a></li>
                      <li><a href="#">Сладкое</a></li>
                    </ul>
                  </li>
                </ul>
              </li>

              <li class="menu--column">
                <ul>
                  <li class="menu--group">
                    <span class="menu-group--caption">Цена</span>
                    <ul>
                      <li><a href="#">500 - 1 000 руб.</a></li>
                      <li><a href="#">1 000 - 1 500 руб.</a></li>
                      <li><a href="#">1 500 - 3 000 руб.</a></li>
                      <li><a href="#">3 000 - 5 000 руб.</a></li>
                      <li><a href="#">5 000 - 15 000 руб.</a></li>
                      <li><a href="#">15 000 - 30 000 руб.</a></li>
                      <li><a href="#">30 000 руб. и выше</a></li>
                    </ul>
                  </li>

                  <li class="menu--group">
                    <span class="menu-group--caption">По событиям</span>
                    <ul>
                      <li><a href="#">Вино в подарок</a></li>
                      <li><a href="#">Для шумных вечеринок</a></li>
                      <li><a href="#">На природе</a></li>
                      <li><a href="#">Для двоих</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
            </ul>
          </li>

          <li class="menu--body column-group-menu">
            <ul>
              <li class="menu--column">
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
              </li>

              <li class="menu--column">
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
              </li>

              <li class="menu--column menu-slider-column">
                <div class="menu-slider-column--caption">Вина<br> со срочной доставкой</div>
                <div class="vitrine tile-view menu-slider js-menu-slider">
                  <a href="#" class="product">
                    <div class="product--image">
                      <img src="/f/images/product.jpg" alt="" />
                    </div>
                    <div class="product--name">
                      Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                    </div>
                    <div class="product--price">
                      <div class="product-price--label">
                        Цена
                      </div>
                      <div class="group">
                        <div class="old-price">500 000</div>
                        <div class="price">265 855</div>
                      </div>
                      <div cpass="product-price--currency">
                        руб.
                      </div>
                    </div>
                  </a>
                  <a href="#" class="product">
                    <div class="product--image">
                      <img src="/f/images/product.jpg" alt="" />
                    </div>
                    <div class="product--name">
                      Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                    </div>
                    <div class="product--price">
                      <div class="product-price--label">
                        Цена
                      </div>
                      <div class="group">
                        <div class="old-price">500 000</div>
                        <div class="price">265 855</div>
                      </div>
                      <div cpass="product-price--currency">
                        руб.
                      </div>
                    </div>
                  </a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>';

    return $menu;
  }

  private static function createSubmenu($label, $items)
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
}