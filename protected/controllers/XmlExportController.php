<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

Yii::import('frontend.share.components.SqlIterator');
Yii::import('ext.xml.src.XmlLoader');
XmlLoader::load();

class XmlExportController extends FController
{
  protected function beforeAction($action)
  {
    Yii::app()->log->getRoutes()[1]->enabled = false;
    return parent::beforeAction($action);
  }

  public function actionIndex($id)
  {
    $method = $id.'Xml';

    if( method_exists($this, $method) )
    {
      /**
       * @var AbstractXml $xml
       */
      $xml = $this->$method();
      $xml->init();
      $xml->render();
    }
    else
    {
      throw new BadMethodCallException('Вызываемый метод не существует.');
    }
  }

  //Выгружаются товары
  protected function yandexXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateYandexOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'yandex_all',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаются товары
  protected function yandex_doubleXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1']);
    $offerCriteria->join = 'LEFT JOIN {{product_assignment}} AS a ON a.product_id = t.id';
    $offerCriteria->addInCondition('a.section_id', [SportivHelper::SECTION_ID_BEGOVEL, SportivHelper::SECTION_ID_BIKE]);

    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addInCondition('a.section_id', [SportivHelper::SECTION_ID_BEGOVEL, SportivHelper::SECTION_ID_BIKE]);

    $categories = new ExportCategoryDataProvider();
    $categories->criteria = $categoryCriteria;

    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateYandexOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],
    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'yandex_all_double',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function wikimartXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportOfferDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateWikimartOfferCommand::createOffer',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],
    ]);

    $shop = array_merge($this->getShopInfo(), ['delivery' => XmlElement::create('local_delivery_cost', 0)]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'wikimart_all',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $shop,
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function activizmXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateActivizmOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'activizm_all',
      'writer' => new YmlWriter(new XMLWriter()),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));

  }

  protected function priceXml()
  {
    $criteria = new CDbCriteria();

    return Yii::createComponent(array(
      'class' => 'YandexMarketXml',
      'criteria' => $criteria,
      'dataProviderClass' => 'YandexPriceDataProvider',
    ));
  }

  protected function getShopInfo()
  {
    return [
      'name' => ['name' => 'name', 'value' => 'Sportiv'],
      'company' => ['name' => 'company', 'value' => 'Sportiv'],
      'url' => ['name' => 'url', 'value' => 'http://www.sportiv.ru/'],
      'currencies' => [
        'name' => 'currencies',
        'value' => [
          ['name' => 'currency', 'attributes' => ['id' => 'RUR', 'rate' => '1']],
        ]
      ],
      'delivery' => [
        'name' => 'delivery-options',
        'value' => [
          ['name' => 'option', 'attributes' => ['cost' => '0', 'days' => '1-2', 'order-before' => 16]],
          ['name' => 'option', 'attributes' => ['cost' => '400', 'days' => '1-2', 'order-before' => 16]],
        ]
      ],
    ];
  }

  protected function sitemapXml()
  {
    $path = Yii::getPathOfAlias('frontend.models.sitemap.generators');
    $generatorFactory = new GeneratorFactory($path, Yii::app()->controller);

    return Yii::createComponent(array(
      'class' => 'SitemapXml',
      'filePath' => 'f/xml/sitemap.xml',
      'routes' => SitemapRoute::model()->findAll(),
      'generators' => $generatorFactory->getGenerators(),
    ));
  }
}