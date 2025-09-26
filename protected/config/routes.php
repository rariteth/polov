<?php
return array(
  // template
  'templateProfileData' => array('template/profileData', 'pattern' => 'templates/<url:(personal|personal_password|personal_history)>'),
  'templateBasket' => array('template/basket', 'pattern' => 'templates/basket_step_<step:(1|2|3)>'),
  'templateEmail' => array('template/email', 'pattern' => 'templates/email'),
  'template' => array('template/index', 'pattern' => 'templates/<url:\w+>'),

  'error' => array('error/error', 'pattern' => '404'),

  // index
  'index' => array('index/index', 'pattern' => '/'),

  // search
  'search' => array('search/index', 'pattern' => 'search/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'searchPredictive' => array('search/predictive', 'pattern' => 'fast_search'),

  // xml
  'xmlExport' => array('xml/<action>', 'pattern' => '<action:\w+>_xml', 'shouldRemember' => false),

  'retailCrm' => array('retailCrm/icml', 'pattern' => 'retail_crm', 'urlSuffix' => '.icml'),
  'retailCrmRefreshOrder' => array('retailCrm/refreshOrder', 'pattern' => 'retail_crm/refresh_order',),

  // info
  'info' => array('info/index', 'pattern' => '<url:[\w\-\/]+>', 'class' => 'DBRule', 'models' => array('url' => 'Info')),

  // contacts
  'contact' => array('contact/index', 'pattern' => 'contacts'),
  'contactsForm' => array('contact/form', 'pattern' => 'contacts/form'),

  // sitemap
  'sitemap' => array('sitemap/index'),

  // compare
  'compare' => array('compare/index', 'pattern' => 'compare'),
  'compareAdd' => array('compare/add', 'pattern' => 'compare/add'),
  'compareClear' => array('compare/clear', 'pattern' => 'compare/clear'),
  //'compareRemove' => array('compare/remove', 'pattern' => '<url:compare\/remove>/<id:\d+>'),
  //'compareClearGroup' => array('compare/clearGroup', 'pattern' => '<url:compare\/clear_group>/<id:\d+>'),

  // user
  'userRegistration' => array('user/registration', 'pattern' => 'user/registration', 'shouldRemember' => false),
  //'userLoginShortUrl' => array('user/loginShortUrl', 'pattern' => 'l', 'shouldRemember' => false),
  'userLogin' => array('user/login', 'pattern' => 'user/login', 'shouldRemember' => false),
  'userLogout' => array('user/logout', 'pattern' => 'profile/logout', 'shouldRemember' => false),
  'userRestorePasswordByHash' => array('user/restorePasswordByHash', 'pattern' => 'user/restore/<hash:\w+>', 'shouldRemember' => false),
  'userRestore' => array('user/restore', 'pattern' => 'user/restore', 'shouldRemember' => false),
  // 'userSocialLogin' => array('user/socialLogin', 'pattern' => 'user/socialLogin/<service:\w+>', 'shouldRemember' => false),

  // userProfile
  //'userProfile' => array('userProfile/profile', 'pattern' => 'user', 'shouldRemember' => false),
  'userProfileData' => array('userProfile/data', 'pattern' => 'user/data', 'shouldRemember' => false),
  'userProfileChangePassword' => array('userProfile/changePassword', 'pattern' => 'user/change_password', 'shouldRemember' => false),
  'userProfileHistoryOrders' => array('userProfile/historyOrders', 'pattern' => 'user/orders/history', 'shouldRemember' => false),
  //'userProfileSocial' => array('userProfile/social', 'pattern' => 'user/social', 'shouldRemember' => false),
  //'userProfileBindSocial' => array('userProfile/bindSocial', 'pattern' => 'user/bind/<service:\w+>', 'shouldRemember' => false),
  //'userUnsubscribe' => array('userProfile/unsubscribe', 'pattern' => 'user/unsubscribe/<hash:(.*)>'),

  // forms
  'callback' => array('callback/index', 'pattern' => 'callback'),
  'response' => array('response/add', 'pattern' => 'add_response'),
  'dumpForm' => array('dumpForm/index', 'pattern' => 'get_dump'),
  'choice' => array('form/city', 'pattern' => 'choice'),
  //'partner' => ['form/formPartner', 'pattern' => 'form-partner'],
  //'provider' => ['form/formProvider', 'pattern' => 'form-provider'],

  // order

  // Первый и второй шаг совмещеные в один
  //'orderOrder' => array('order/order', 'pattern' => 'order_first_step'),
  'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
  'orderSecondStep' => array('order/secondStep', 'pattern' => 'order_second_step'),
  'orderThirdStep' => array('order/thirdStep', 'pattern' => 'order_third_step'),
  'orderThirdStepPayment' => array('order/paymentSuccess', 'pattern' => 'order_payment_success'),

  // basket
  'basket' => array('basket/ajax', 'pattern' => 'basket/ajax'),
  'basketFastOrder' => array('basket/fastOrder', 'pattern' => 'basket/fastorder'),
  'basketFavoritesOrder' => array('basket/favoritesOrder', 'pattern' => 'basket/favoritesorder'),
  'basketRequest' => array('basket/request', 'pattern' => 'basket/request'),
  'basketRepeatOrder' => array('basket/repeatOrder', 'pattern' => 'basket/repeat'),
  'basketListToBasket' => array('basket/listToBasket', 'pattern' => 'basket/add_list'),

  // payment system
  'paymentCheck' => array('payment/check', 'pattern' => 'payment/check'),
  'paymentResult' => array('payment/result', 'pattern' => 'payment/result'),
  'paymentSuccess' => array('payment/success', 'pattern' => 'payment/success'),
  'paymentFailure' => array('payment/failure', 'pattern' => 'payment/failure'),
  'paymentCapture' => array('payment/capture', 'pattern' => 'payment/capture'),

  // favorite
  'favorite' => array('favorite/index', 'pattern' => 'favorite'),
  'favoriteMergeWithBasket' => array('favorite/mergeWithBasket', 'pattern' => 'basket/favorite_to_basket'),
  'favoriteMergeWithCompare' => array('favorite/mergeWithCompare', 'pattern' => 'favorite/favorite_to_compare'),
  'favoriteClear' => array('favorite/clear', 'pattern' => 'favorite/clear'),
  // visited
  //'visited' => array('visited/index', 'pattern' => 'visited'),

  // products
  //'productFastOrder' => array('product/fastOrder', 'pattern' => 'fastorder/<id:\d+>'),
  //'productAddThroughPopup' => array('product/addThroughPopup', 'pattern' => 'choose_pickpoint'),
  'productRelatedProducts' => array('product/relatedProducts', 'pattern' => 'related_products'),
  'productRelatedProductsNews' => array('product/relatedProductsNews', 'pattern' => '<url:[\w\-]+>/related_products/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('url' => 'News')),
  'productCategories' => array('product/categories', 'pattern' => 'brands'),
  'productCategory' => array('product/category', 'pattern' => 'brands/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productTagRegions' => array('product/tagregions', 'pattern' => '<city>/tag/<url:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productTag' => array('product/tag', 'pattern' => 'tag/<url:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  //'productSelection' => array('product/selection', 'pattern' => 'bikes/catalog/<page:\d+>', 'defaultParams' => array('page' => 1)),

  // db routing
  'productOneRegions' => array('product/oneregions', 'pattern' => '<city>/p-<url:[\w\-.]+>/', 'models' => array('url' => 'Product'), 'class' => 'DBRule'),
  'productOneOffer' => array('product/one', 'pattern' => 'p-<url:[\w\-.]+>/offer-<offerId:\d+>', 'models' => array('url' => 'Product', 'id'=>'ProductOffer'), 'class' => 'DBRule'),
  'productOne' => array('product/one', 'pattern' => 'p-<url:[\w\-.]+>/', 'models' => array('url' => 'Product'), 'class' => 'DBRule'),
  'productPartitionRegions' => array('product/partitionregions', 'pattern' => '<city:\w+>/<partition:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition')),
  'productPartition' => array('product/partition', 'class' => 'DBRule', 'pattern' => '<partition:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition')),
  'productSectionRegions' => array('product/sectionregions', 'class' => 'DBRule', 'pattern' => '<city>/<section:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection')),
  'productSection' => array('product/section', 'class' => 'DBRule', 'pattern' => '<section:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection')),
  //'productSectionCategory' => array('product/sectionCategory', 'class' => 'DBRule', 'pattern' => 'catalog/<section:\w+>/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection', 'category' => 'ProductCategory')),
  //'productSectionCategoryYear' => array('product/sectionCategoryYear', 'class' => 'DBRule', 'pattern' => 'catalog/<section:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  //'productTypeCategoryYear' => array('product/typeCategoryYear', 'class' => 'DBRule', 'pattern' => 'catalog/<type:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('type' => 'ProductType', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  //'productTypeYear' => array('product/typeYear', 'class' => 'DBRule', 'pattern' => 'catalog/<type:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('type' => 'ProductType', 'year' => 'ProductYear')),
  //'productType' => array('product/type', 'class' => 'DBRule', 'pattern' => '<type:[\w\-]+>/<page:\d+>', 'models' => array('type' => 'ProductType'), 'defaultParams' => array('page' => 1)),
  //'productNovelty' => array('product/novelty', 'class' => 'DBRule', 'pattern' => 'novelty/<page:\d+>', 'defaultParams' => array('page' => 1)),
  //'productSale' => array('product/sale', 'class' => 'DBRule', 'pattern' => 'sale/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productIconRegions' => array('product/iconregions',  'pattern' => '<city>/<icon:(novelties|discounts|leaders|recommend)>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productIcon' => array('product/icon',  'pattern' => '<icon:(novelties|discounts|leaders|recommend)>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  //'productTypeCategory' => array('product/typeCategory', 'class' => 'DBRule', 'pattern' => 'brands/<category:\w+>/<type:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('category' => 'ProductCategory', 'type' => 'ProductType')),
  //'productCollection' => array('product/collection', 'class' => 'DBRule', 'pattern' => 'catalog/<collection:\w+>/<page:\d+>', 'models' => array('collection' => 'ProductCollection'), 'defaultParams' => array('page' => 1)),
  //'productCollectionCategory' => array('product/collectionCategory', 'class' => 'DBRule', 'pattern' => 'brands/<category:\w+>/<collection:\w+>/<page:\d+>', 'models' => array('collection' => 'ProductCollection', 'category' => 'ProductCategory'), 'defaultParams' => array('page' => 1)),
  
  'productArchive' => array('product/archive', 'pattern' => 'archive/<page:\d+>', 'defaultParams' => array('page' => 1) ),
  
  // news подлючается из модуля

  // actions
  'actionOne' => array('action/one', 'pattern' => 'actions/<url:[\w\-]+>'),

  'locationSetByAddress' => ['location/setByAddress', 'pattern' => 'location/address'],
  'locationSetById' => ['location/setById', 'pattern' => 'location/id/<id:\d+>'],
  'locationConfirmed' => ['location/confirm', 'pattern' => 'location/confirm'],

  // link
  'linkIndex' => array('link/index', 'pattern' => 'resources/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkSection' => array('link/section', 'pattern' => 'resources/<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkAdd' => array('link/add', 'pattern' => 'links/add'),

  // captcha
  //'captchaImg' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/v/<code:\w+>'),
  //'captchaRef' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/<refresh:refresh>/<code:\w+>'),

  //'popup' => array('popup/popup', 'pattern' => 'popup/<popup:\w+>'),

  //region
  /*  'region' => array('region/index', 'pattern' => 'region'),
    'regionSearch' => array('region/search', 'pattern' => 'region/search'),
    'regionCancelConfirm' => array('region/cancelConfirm', 'pattern' => 'region/cancel_confirm'),*/

  //'creditSystem' => array('creditSystem/index', 'pattern' => 'credit/<creditSystemType:\w+>/<encryptedOrderId:[\w\d]+>'),
);
