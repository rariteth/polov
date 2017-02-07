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
   * @return array
   * Пример использования:
   * ViewHelper::menu($part, array('label' => 'name', 'url' => 'url'), array('itemTemplate' => '{menu} ({linkCount})'))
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
    if( preg_match_all('/{([^{}\s]*)}/', $template, $matches) )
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
      $template = preg_replace('/({[^{}\s]*})/', '', $template);

    return $template;
  }

  /**
   * @return Contact|FActiveRecord|null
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
   * Показать flash сообщение
   *
   * @param $message
   * @param string $key
   */
  public static function showFlash($message, $key = 'success')
  {
    Yii::app()->user->setFlash($key, $message);
  }

  public static function getBasketButtonForOffer(ProductOffer $offer, array $options = array(), $buttonText = array('Купить', 'В корзине'))
  {
    return Yii::app()->controller->basket->ui->buttonAdd($offer, $buttonText, $options);
  }

  public static function getCardBasketButton(Product $product, array $options = array(), $buttonText = array('Купить', 'В корзине'))
  {
    return self::getBasketButtonByType('card', $product, $options, $buttonText);
  }

  public static function getBasketButton(Product $product, array $options = array(), $buttonText = array('Купить', 'В корзине'))
  {
    return self::getBasketButtonByType('noCard', $product, $options, $buttonText);
  }

  protected static function getBasketButtonByType($type, Product $product, array $options, $buttonText)
  {
    $basket = Yii::app()->controller->basket->ui;

    if( $product->isNotAvailable())
    {
      $options['class'] = 'btn green-contour-btn h33btn w142btn s14 one-click-btn';
      return self::getFastOrderButton($product, $options, 'Оставить заявку');
    }

    if( $product->status_call )
    {
      return self::getFastOrderButton($product, $options, 'Купить', ['titleText' => Yii::app()->controller->textBlock('fake_popup_text')]);
    }

    if( $product->isSetOffers() )
    {
      if( $product->isMoreOneOffer() )
      {
        if( $type == 'card' )
        {
          $button = $basket->buttonAddThroughPopup($product, $buttonText, $options);
          return '<div>'.$button.'</div>'.$basket->buttonAddEmpty($buttonText, CMap::mergeArray(array('style' => 'display: none'), $options));
        }
        else
        {
          return $basket->buttonAddThroughPopup($product, $buttonText, $options);
        }
      }
      else
      {
        return self::getBasketButtonForOffer(Arr::reset($product->getOffers()), $options, $buttonText);
      }
    }

    return $basket->buttonAdd($product, $buttonText, $options);
  }

  public static function getFastOrderButton(Product $product, array $options = array('class' => 'btn green-contour-btn h33btn s13 uppercase one-click-btn fl'), $buttonText = 'Купить в 1 клик', $formData = array())
  {

    $formData = array_merge(['titleText' => 'Менеджер свяжется с Вами в ближайшее время'], $formData);
    /*    $formData = CMap::mergeArray([
      'titleText' => 'Менеджер свяжется с Вами в ближайшее время',
      'url' => $product->getUrl(),
      'price' => PriceHelper::price($product->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $product->getImage()->pre,
      'name' => $product->name,
    ], $formData);*/

    $element = $product;
    if( $product->isSetOffers() )
    {
      $element = Arr::reset($product->getOffers());
    }

    return Yii::app()->controller->basket->ui->buttonFastOrder($element, $buttonText, $options, $formData);
  }

  public static function getOfferElement(ProductOffer $offer, $options = array(), $content = '')
  {
    $options['data-name'] = CHtml::encode($offer->getShortName());
    $options = CMap::mergeArray($options, Yii::app()->controller->basket->ui->prepareInputData($offer));

    return CHtml::tag('span', $options, $content);
  }

  public static function getBasketSumWithoutDiscount()
  {
    $sum = 0;
    /**
     * @var Product|ProductOffer $basketElement
     */
    foreach(Yii::app()->controller->basket->collection->getIterator() as $basketElement)
    {
      $price = PriceHelper::isNotEmpty($basketElement->getPriceOld()) ? $basketElement->getPriceOld() : $basketElement->getPrice();
      $sum += $basketElement->collectionAmount * $price;
    }

    return $sum - self::getBasketServicesSum();
  }

  public static function getBasketServicesSum()
  {
    $sum = 0;
    /**
     * @var Product|ProductOffer $basketElement
     */
    foreach(Yii::app()->controller->basket->collection->getIterator() as $basketElement)
    {
      if( $basketElement instanceof Product && $basketElement->isService() )
        $sum += $basketElement->collectionAmount * $basketElement->getPrice();
    }

    return $sum;
  }

  public static function getUserAgreement()
  {
    return Info::model()->findByPk(Info::USER_AGREEMENT_ID)->content;
  }

  public static function showHeaderIcon($model = null)
  {
    if( empty($model) || empty($model->icon) )
      return;

    $frames = isset($model->icon_frame) ? $model->icon_frame : 1;

    echo '<span class="section-icon frames-'.$frames.'">'.CHtml::image($model->iconImage->__toString()).'</span>';
  }

  public static function showProductIcons(Product $data, $withStatic = false)
  {
    $icons = array();
    $url = Yii::app()->controller->createUrl('product/icon', array('partition' => $data->partition->url, 'icon' => ''));

    if( $data->special_price )
      $icons[] = '<span class="simple-icon specialnaya-tsena'.($withStatic ? ' static-icon' : '').'"><a href="{specialnaya-tsena}"><span>Специальная<br>цена</span></a></span>';

    if( $data->sale )
      $icons[] = '<span class="simple-icon rasprodazha"><a href="{rasprodazha}"><span>Тотальная<br>распродажа</span></a></span>';

    if( $data->hit )
      $icons[] = '<span class="simple-icon hit"><a href="{hit-prodazh}">Хит продаж</a></span>';

    if( $data->action )
      $icons[] = '<span class="simple-icon akciya"><a href="{akciya}">Акция</a></span>';

    if( $data->novelty )
      $icons[] = '<span class="simple-icon novinka"><a href="{novinka}">Новинка</a></span>';

    if( $data->gift )
      $icons[] = '<span class="simple-icon podarok"><a href="{podarok}">Подарок</a></span>';

    array_walk($icons, function(&$icon) use ($data, $url) {
      $icon = preg_replace('/{([\w\-]+)}/', $url.'$1/', $icon);
    });

    echo implode(' ', array_slice($icons, 0, 3));
  }

  /**
   * @param null|ProductType|ProductCollection $model
   */
  public static function showTypeNavigation($model = null)
  {
    if( empty($model) )
      return;

    if( $model instanceof ProductType )
      $typeModel = $model;
    else if( $model instanceof ProductCollection )
      $typeModel = $model->type;
    else
      return;

    if( $typeModel->show_collection_menu )
    {
      Yii::app()->controller->renderPartial('menu/_type_menu', [
        'typeMenu' => Yii::app()->controller->getMenuBuilder()->getCollectionMenu($typeModel->id),
        'typeId' => $model instanceof ProductCollection ? $model->id : null
      ]);
    }
    else
    {
      Yii::app()->controller->renderPartial('menu/_type_menu', [
        'typeMenu' => Yii::app()->controller->getMenuBuilder()->getTypeMenu($typeModel->section->id),
        'typeId' => $typeModel->id
      ]);
    }

    if( $menu = Yii::app()->controller->getMenuBuilder()->getTypeSubMenu($typeModel->id) )
    {
      Yii::app()->controller->renderPartial('menu/_tag_nav', ['customTypeMenu' => $menu]);
    }
  }

  /**
   * @param ProductCategory $model
   * @param array $models
   */
  public static function showCategoryNavigation($model = null, $models = [])
  {
    if( empty($model) )
      return;

    if( !($model instanceof ProductCategory) )
      return;

    $menu = Yii::app()->controller->getMenuBuilder()->getCategoryTypeMenu(Yii::app()->controller->getCurrentPartition(), $model->id);

    $selectedCategory = null;
    foreach($models as $item)
    {
      if( $item instanceof ProductType )
      {
        $selectedCategory = $item;
        break;
      }
    }

    Yii::app()->controller->renderPartial('menu/_type_menu', [
      'typeMenu' => $menu,
      'typeId' => isset($selectedCategory) ? $selectedCategory->id : null
    ]);
  }

  /**
   * @return Product[]
   */
  public static function getBasketGiftList()
  {
    /**
     * @var Product[] $gifts
     */
    $gifts = array();

    foreach(Yii::app()->controller->basket->collection->getIterator() as $element)
    {
      $product = $element instanceof ProductOffer ? $element->product : $element;

      foreach($product->getGifts() as $gift)
      {
        if( !isset($gifts[$gift->id]) )
        {
          $gifts[$gift->id] = $gift;
        }
      }
    }

    return $gifts;
  }

  public static function getBasketGiftSum()
  {
    $sum = 0;

    foreach(Yii::app()->controller->basket->collection->getIterator() as $element)
    {
      $product = $element instanceof ProductOffer ? $element->product : $element;

      $sum += $element->collectionAmount * $product->getGiftPrice();
    }

    return $sum;
  }

  public static function getBasketGiftAmount($giftId)
  {
    $amount = 0;

    foreach(Yii::app()->controller->basket->collection->getIterator() as $element)
    {
      $product = $element instanceof ProductOffer ? $element->product : $element;

      foreach($product->getGifts() as $gift)
      {
        if( $gift->id == $giftId )
          $amount += $element->collectionAmount;
      }
    }

    return $amount;
  }

  public static function showFakeIcon(Product $product)
  {
    if( !Yii::app()->user->isCallcenterOperator() || !$product->status_call )
      return;

    echo CHtml::tag('span', ['class' => 'fictive-icon'], 'Фиктивный товар');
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

  /**
   * @param ProductSection $model
   * @param integer $amount
   */
  public static function showProductTypeBySection($model, $amount)
  {
    $name = preg_match('/услуги/iu', $model->name) ? 'тариф,тарифа,тарифов' : 'модель,модели,моделей';

    echo Utils::plural($amount, $name);
  }

  public static function isSubgroupEmpty($subgroupList)
  {
    if( empty($subgroupList) )
      return true;

    if( count($subgroupList) == 1 && empty(key($subgroupList)) )
      return true;

    return false;
  }

  public static function getAmountDetails(RemainderList $remainderList, $offer)
  {
    $allWarehousesAvailableAmount = 0;
    $shopsAvailableAmount = 0;
    foreach($remainderList->getWarehouses() as $warehouse)
    {
      if( $amount = $remainderList->getAmount($warehouse, $offer) )
      {
        $allWarehousesAvailableAmount++;
        if( $warehouse->isShowOnUserTable() )
          $shopsAvailableAmount++;
      }
    }

    return [
      'allWarehousesAvailableAmount' => $allWarehousesAvailableAmount,
      'shopsAvailableAmount' => $shopsAvailableAmount,
    ];
  }

  /**
   * @param ProductOffer[] $offers
   * @param $part
   *
   * @return bool
   */
  public static function isSetNamePart($offers = [], $part)
  {
    foreach($offers as $offer)
    {
      if( !empty($offer->getShortNamePart($part)) )
        return true;
    }

    return false;
  }

  public static function allowedShowTableSize(Product $model)
  {
    if( $model->isNotAvailable() || !$model->isSetOffers(false) )
      return false;

    if( $offers = $model->getOffers(false) )
    {
      if( !self::isSetNamePart($offers, 1) && !self::isSetNamePart($offers, 2) )
        return false;
    }

    return true;
  }

  public static function showLeftCatalogTextBlock(FController $controller)
  {
    if( $controller instanceof ProductController )
      echo $controller->textBlockRegister('Тексторый блок в каталоге слева '.$controller->getCurrentPartition());
  }

  public static function showBottomPartitionTextBlock(FController $controller, ProductPartition $model)
  {
     echo $controller->textBlockRegister('Тексторый блок раздела "'.$model->name.'" (низ)');
  }

  /**
   * @return Product[]
   */
  protected static function getBasketProducts()
  {
    $products = [];

    /**
     * @var Product|ProductOffer $element
     */
    foreach(Yii::app()->controller->basket->collection->getIterator() as $element)
    {
      $products[] = $element instanceof ProductOffer ? $element->product : $element;
    }

    return $products;
  }
}