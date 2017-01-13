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
    //Исключаем услуги, аренду, уценку
    $excluded = Yii::app()->db->createCommand()
      ->select('t.id')
      ->from('{{product}} as t')
      ->leftJoin('{{product_assignment}} as a', 'a.product_id = t.id')
      ->where('a.section_id IN(11, 23) OR a.type_id IN(18, 85, 167)')
      ->orWhere('t.articul like \'%-DC%\'')
      ->orWhere('t.name LIKE \'%уцен%\'')
      ->queryColumn();

    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->addNotInCondition('t.id', $excluded);

    //Эти товары не лежат в уценке но имеют в названии "уценка"
    $offerCriteria->addNotInCondition('t.id', [237222, 237225, 237226, 237227, 243830, 244115, 244215, 244216, 249188, 254181]);

    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addNotInCondition('a.product_id', $excluded);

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
      'file' => 'yandex_all',
      'cacheDuration' => 60 * 60 * 3,
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаются товары без UTM меток
  protected function yandexNoUtmXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->join = 'LEFT JOIN {{product_assignment}} AS a ON a.product_id = t.id';
    //Исключаем хранение и обслуживание
    $offerCriteria->addNotInCondition('a.section_id', [23]);

    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addNotInCondition('a.section_id', [23]);

    $categories = new ExportCategoryDataProvider();
    $categories->criteria = $categoryCriteria;

    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateYandexOfferNoUtmCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],
    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'yandex_no_utm',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаем торговые предложения
  protected function wikimartXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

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
      'cacheDuration' => 60 * 60 * 3,
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $shop,
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаем товары. Торговые предложения прикрепляются к товару, в <variantList>
  protected function activizmXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ActivizmProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateActivizmOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],
    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'activizm_all',
      'cacheDuration' => 60 * 60 * 3,
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаются товары. только велосипеды и беговелы
  protected function yandexDoubleXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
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

  //Выгружаются только товары из фитнеса
  protected function yandexFitnessXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->join = 'LEFT JOIN {{product_assignment}} AS a ON a.product_id = t.id';
    $offerCriteria->addInCondition('a.section_id', [
      SportivHelper::SECTION_ID_CARDIO,
      SportivHelper::SECTION_ID_POWER_EQUIPMENT,
      SportivHelper::SECTION_ID_FITNESS,
      SportivHelper::SECTION_ID_IRON,
      SportivHelper::SECTION_ID_FIGHTING,
    ]);

    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addInCondition('a.section_id', [
      SportivHelper::SECTION_ID_CARDIO,
      SportivHelper::SECTION_ID_POWER_EQUIPMENT,
      SportivHelper::SECTION_ID_FITNESS,
      SportivHelper::SECTION_ID_IRON,
      SportivHelper::SECTION_ID_FIGHTING,
    ]);

    $categories = new ExportCategoryDataProvider();
    $categories->criteria = $categoryCriteria;

    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateYandexFitnessOfferCommand::createProduct',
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

  //Выгрузка торговых предложений. Только велосипеды.
  protected function admitadBikesXml()
  {
    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addInCondition('a.section_id', [SportivHelper::SECTION_ID_BIKE]);

    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->join = 'LEFT JOIN {{product_assignment}} AS a ON a.product_id = t.id';
    $offerCriteria->addInCondition('a.section_id', [SportivHelper::SECTION_ID_BIKE]);

    $categories = new ExportCategoryDataProvider();
    $categories->criteria = $categoryCriteria;
    $offers = Yii::createComponent([
      'class' => 'ExportOfferDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateAdmitadOfferCommand::createOffer',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],
    ]);

    $shop = array_merge($this->getShopInfo(), ['delivery' => XmlElement::create('local_delivery_cost', 0)]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'admitad_bikex',
      'cacheDuration' => 60 * 60 * 3,
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $shop,
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгрузка торговых предложений. Все кроме велосипедов.
  protected function admitadXml()
  {
    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addInCondition('a.section_id', [4, 5, 7, 8, 9, 10]);

    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->join = 'LEFT JOIN {{product_assignment}} AS a ON a.product_id = t.id';
    $offerCriteria->addInCondition('a.section_id', [4, 5, 7, 8, 9, 10]);

    $categories = new ExportCategoryDataProvider();
    $categories->criteria = $categoryCriteria;
    $offers = Yii::createComponent([
      'class' => 'ExportOfferDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateAdmitadOfferCommand::createOffer',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],
    ]);

    $shop = array_merge($this->getShopInfo(), ['delivery' => XmlElement::create('local_delivery_cost', 0)]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'admitad',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $shop,
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  //Выгружаются торговые предложения
  protected function dochkiXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportOfferDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateDochkiOfferCommand::createOffer',
      'fetch' => ['assignments', 'images', 'offers', 'offerParameters', 'parameters', 'remainders'],
    ]);

    $shop = array_merge($this->getShopInfo(), ['delivery' => XmlElement::create('local_delivery_cost', 0)]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'dochki',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $shop,
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function nadaviXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateNadaviOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'nadavi',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function priceXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreatePriceOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'price',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function googleXml()
  {
    //Исключаем услуги, аренду, уценку
    $excluded = Yii::app()->db->createCommand()
      ->select('t.id')
      ->from('{{product}} as t')
      ->leftJoin('{{product_assignment}} as a', 'a.product_id = t.id')
      ->where('a.section_id IN(11, 23) OR a.type_id IN(18, 85, 167)')
      ->queryColumn();

    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->addNotInCondition('t.id', $excluded);
    //Эти товары не лежат в уценке но имеют в названии "уценка"
    $offerCriteria->addNotInCondition('t.id', [237222, 237225, 237226, 237227, 243830, 244115, 244215, 244216, 249188, 254181]);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportOfferDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateGoogleOfferCommand::createOffer',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],
    ]);

    return Yii::createComponent(array(
      'class' => 'GoogleXmlBuilder',
      'file' => 'google',
      'writer' => new BaseXmlWriter(new XMLWriter()),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function mailXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateMailOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'mail',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function recreativeXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateRecreativeOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'recreative',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function sravniXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateSravniOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'sravni',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function poiskXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreatePoiskOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'poisk',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }

  protected function tuiXml()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);

    $categories = new ExportCategoryDataProvider();
    $offers = Yii::createComponent([
      'class' => 'ExportProductDataProvider',
      'iterator' => new SqlIterator($offerCriteria, '{{product}}', 't'),
      'offerHandler' => 'CreateTuiOfferCommand::createProduct',
      'fetch' => ['assignments', 'images', 'offers', 'parameters', 'remainders'],

    ]);

    return Yii::createComponent(array(
      'class' => 'YandexXmlBuilder',
      'file' => 'tui',
      'writer' => new YmlWriter(new XMLWriter()),
      'shop' => $this->getShopInfo(),
      'categories' => $categories->getData(),
      'offers' => $offers->getData(),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ));
  }


  protected function admitadOrdersXml()
  {
    return Yii::createComponent([
      'class' => 'AdmitadXmlBuilder',
      'orders' => Order::model()->findAll('(status_id = :canceled OR status_id = :completed) and type = "admitad" ', [
        ':canceled' => 6,
        ':completed' => 10,
      ]),
      'file' => 'admitad',
      'writer' => new BaseXmlWriter(new XMLWriter()),
      'force' => Yii::app()->request->getParam('force') === 'force',
    ]);
  }

  protected function getShopInfo()
  {
    return [
      'name' => ['name' => 'name', 'value' => 'Sportiv'],
      'company' => ['name' => 'company', 'value' => 'Sportiv'],
      'url' => ['name' => 'url', 'value' => Yii::app()->homeUrl],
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