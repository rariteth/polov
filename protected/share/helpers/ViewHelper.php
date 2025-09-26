<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ViewHelper
{
  static $imageSizeCache;

  private static $unitLIst;

  public static function brToEndLine($string, $endLine = "\r\n")
  {
    return preg_replace('/(<\s*br\s*\/?>)/i', $endLine, $string);
  }

  /**
   * Формат задание продуктов {products:1,2,4,6}
   * Формат задание продуктов {productGroups:1,2}
   *
   * @param $content
   * @param $productListView
   * @param bool $sorting
   * @param bool $pagination
   *
   * @return string
   * @throws CException
   */
  public static function insertProductList($content, $productListView, $sorting = false, $pagination = false)
  {
    Yii::import('backend.modules.product.modules.group.frontend.ProductGroup');

    if( preg_match_all('/{((products|productGroups):[^{}\s]*)}/', $content, $matches) )
    {
      $replaceArray = array();
      foreach(Arr::reset($matches) as $matchIndex => $expression)
      {
        $attribute = $matches[1][$matchIndex];
        list($dataType, $idString) = explode(':', $attribute);
        $idList = explode(',', $idString);

        $productIdList = $dataType == 'productGroups' ? ProductGroup::model()->getProductIdList($idList) : $idList;

        $criteria = new CDbCriteria();
        $criteria->addInCondition('t.id', $productIdList);
        $productList = new ProductList($criteria, $sorting, $pagination);
        $dataProvider = $productList->getDataProvider();
        $replaceArray[$expression] = Yii::app()->controller->renderPartial($productListView, ['dataProvider' => $dataProvider], true);
      }

      if( $replaceArray )
        $content = strtr($content, $replaceArray);
    }

    return $content;
  }

  /**
   * Строит виджет FMenu по входному массиву или масииву объектов
   *
   * @param CComponent[]|array $elements
   * @param array $attributeOptions атрибуты для построения эламента массива из объектов
   * @param array $menuOptions опции виджета FMenu
   *
   * @return void Пример использования:
   * Пример использования:
   * ViewHelper::menu($part, array('label' => 'name', 'url' => 'url'), array('itemTemplate' => '{menu} ({linkCount})'))
   * @throws Exception
   */
  public static function menu($elements, $attributeOptions = array(), $menuOptions = array())
  {
    $items = array();

    foreach($elements as $key => $element)
    {
      if( $element instanceof CComponent )
      {
        $item = array();
        foreach($attributeOptions as $name => $attribute)
        {
          $item[$name] = $element->$attribute;
        }
      }
      else
      {
        $item = $element;
      }

      if( isset($menuOptions['itemTemplate']) )
      {
        $item['template'] = self::replace($menuOptions['itemTemplate'], $element);
      }

      $items[$key] = $item;
    }

    Yii::app()->controller->widget('FMenu', CMap::mergeArray($menuOptions, array('items' => $items)));
  }

  public static function mergeMenu(...$menus)
  {
    $merged = [];

    foreach($menus as $menu)
      $merged = array_merge($merged, $menu);

    usort($merged, SortingHelper::sortByPosition());

    return $merged;
  }

  public static function header($header, $tag = 'h1', $htmlOptions = array())
  {
    echo CHtml::tag($tag, $htmlOptions, Yii::app()->meta->setHeader($header));
  }

  /**
   * Заменяет содержащиеся в $template выражения вида {выражение} на своиства или заначения $data
   *
   * @param string $template шаблон
   * @param array|CComponent $data источник данных для замены объект или массив
   * @param bool $clearNotReplaced очистить не замененные выражения default false
   *
   * @return string
   */
  public static function replace($template, $data, $clearNotReplaced = false)
  {
    if( preg_match_all('/{([^{}]*)}/', $template, $matches) )
    {
      $replaceArray = array();
      foreach(Arr::reset($matches) as $matchIndex => $expression)
      {
        $attribute = $matches[1][$matchIndex];

        if( is_array($data) && isset($data[$attribute]) )
          $replaceArray[$expression] = $data[$attribute];
        else if( is_object($data) && isset($data->{$attribute}) )
          $replaceArray[$expression] = $data->{$attribute};

        if( $attribute == 'url' && is_array($replaceArray[$expression]) )
          $replaceArray[$expression] = CHtml::normalizeUrl($replaceArray[$expression]);
      }

      if( $replaceArray )
        $template = strtr($template, $replaceArray);
    }

    if( $clearNotReplaced )
      $template = preg_replace('/({[^{}]*})/', '', $template);

    self::replaceSvg($template);

    return $template;
  }

  public static function replaceSvg(&$text)
  {
    $replaces = [];

    if(preg_match_all('/(svg\([^\)]+\))/', $text, $matches) )
    {
      foreach($matches[0] as $item)
      {
        $svgPath = strtr($item, ['svg(' => '', ')' => '', '"' => '', "'" => '']);
        $replaces[$item] = svg($svgPath);
      }
    }

    $text = strtr($text, $replaces);
  }

  /**
   * @return Contact|SActiveRecord|null
   */
  public static function contact()
  {
    if( $contact = Yii::app()->controller->getHeaderContacts() )
      return $contact;

    return null;
  }

  /**
   * @return ContactField[]
   */
  public static function phones()
  {
    if( $contact = self::contact() )
    {
      return $contact->getFields('phones');
    }

    return array();
  }

  /**
   * @param bool $clear
   *
   * @return ContactField|null|string
   */
  public static function phone($clear = false)
  {
    if( $phones = self::phones() )
    {
      $phone = Arr::reset($phones);

      return $clear ? $phone->getClearPhone() : $phone;
    }

    return null;
  }

  /**
   * @param $phone
   * @param string $flReplace менять начало номера на +7 или 8
   *
   * @return mixed
   */
  public static function getClearPhone($phone, $flReplace = '+7')
  {
    $clearPhone = preg_replace('/[^\d\+]/', '', $phone);
    $clearPhone = preg_replace('/^8(\d\d\d\d\d\d\d\d\d\d)$/', $flReplace.'$1', $clearPhone);
    $clearPhone = preg_replace('/^\+7(\d\d\d\d\d\d\d\d\d\d)$/', $flReplace.'$1', $clearPhone);

    return $clearPhone;
  }

  /**
   * @return ContactField[]
   */
  public static function emails()
  {
    if( $contact = self::contact() )
    {
      return $contact->getFields('emails');
    }

    return array();
  }

  /**
   * @return ContactField[]
   */
  public static function socials()
  {
    if( $contact = self::contact() )
    {
      return $contact->getFields('socials');
    }

    return array();
  }

  /**
   * Показать flash сообщение
   *
   * @param $message
   * @param string $key
   */
  public static function showFlash($message, $key = 'success')
  {
    Yii::app()->user->setFlash($key, $message);
  }

  public static function isBigImage(FActiveImage $image, $minWidth = 1200, $minHeight = 800)
  {
    if( empty($image->name) )
      return false;

    $file = trim((string)$image, '/');

    if( !isset(self::$imageSizeCache[$file]) )
    {
      list($width, $height) = Utils::getImageSize($file);
      self::$imageSizeCache[$file] = $minWidth <= $width && $minHeight <= $height;
    }

    return self::$imageSizeCache[$file];
  }

  public static function echoIfNotEmpty($condition, $out = null)
  {
    if( !empty($condition) )
    {
      echo is_null($out) ? $condition : $out;
    }
  }

  /*
   * @param integer $month month (1-12)
	 * @param string $width month name width. It can be 'wide', 'abbreviated' or 'narrow'.
   */
  public static function translateMonth($month, $width = 'wide')
  {
    return Yii::app()->locale->getMonthName(intval($month), $width, false);
  }

  /**
   * @param DateTime $dateTime
   * @param string $template {d},{Y},{rusMonth}|{rusMonthShort}
   *
   * @return string
   */
  public static function date(DateTime $dateTime, $template = '{d} {rusMonth} {Y}')
  {
    return self::replace($template, [
      'd' => $dateTime->format('d'),
      'rusMonth' => self::translateMonth($dateTime->format('m'), 'wide'),
      'rusMonthMiddle' => mb_substr(self::translateMonth($dateTime->format('m'), 'wide'), 0, 3),
      'rusMonthShort' => self::translateMonth($dateTime->format('m'), 'narrow'),
      'Y' => $dateTime->format('Y')
    ]);
  }

  public static function deliveryPeriodToText(\argilla\order\interfaces\IDelivery $delivery)
  {
    $deliveryTime = [];

    if( $delivery->getMinPeriod() )
      $deliveryTime[] = $delivery->getMinPeriod();

    if( $delivery->getMaxPeriod() && $delivery->getMaxPeriod() != $delivery->getMinPeriod() )
      $deliveryTime[] = $delivery->getMaxPeriod();

    if( !empty($deliveryTime) )
    {
      if( $delivery->getMinPeriod() == $delivery->getMaxPeriod() )
        return $delivery->getMaxPeriod();

      return implode('-', $deliveryTime);
    }

    return null;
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
      throw new RuntimeException('Для ProductParameterName нужно использовать ViewHelper::createFilterParamUrl');

    return CHtml::link($param->value, Yii::app()->request->getFilterUrl([AssignmentHelper::modelToField(get_class($param)) => $param->id], $product->partition->getUrl()));
  }

  /**
   * @param Product $product
   * @param ProductParameterName $param
   * @param string $valueDelimiter
   *
   * @return string
   */
  public static function createFilterParamUrl(Product $product, ProductParameterName $param, $valueDelimiter = ', ')
  {
    if( !($param instanceof ProductParameterName) )
      throw new RuntimeException('ViewHelper::createFilterParamUrl используется только для ProductParameterName');

    return implode($valueDelimiter, array_map(function(ProductParameterVariant $variant) use($product, $param) {

      return CHtml::link($variant->name, Yii::app()->request->getFilterUrl([$param->id => $variant->id], $product->partition->getUrl()));

    }, $param->getValues()));
  }

  public static function getCatalogUrl()
  {
      return Yii::app()->createUrl('product/catalog');
  }

  public static function unit($unitId): string
  {
    if( is_null(self::$unitLIst) )
      self::$unitLIst = Unit::listData();

    return isset(self::$unitLIst[$unitId]) ? self::$unitLIst[$unitId] : '';
  }

  public static function isSectionActiveByCurrentCity(int $sectionId, int $cityId)
  {
	  $sections = Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_category_city`.`section`, `product_category_city`.`city` FROM `product_category_city` WHERE `section` = {$sectionId};")->queryAll();
	  if(empty($sections))
		{
			return true;
		}
		foreach ($sections as $section)
		{
			if($section['city'] == $cityId)
			{
				return true;
			}
		}
	  return false;
  }

	public static function isProductActiveByCurrentCity(int $productId, int $cityId)
	{
		$products = Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_city`.`product`, `product_city`.`city` FROM `product_city` WHERE `product` = {$productId};")->queryAll();
		if(empty($products))
		{
			return true;
		}
		foreach ($products as $product)
		{
			if($product['city'] == $cityId)
			{
				return true;
			}
		}
		return false;
	}
}