<?php
return array(
  // template
  'templateProfileData' => array('template/profileData', 'pattern' => 'templates/<url:(personal|personal_password|personal_history)>'),
  'templateBasket' => array('template/basket', 'pattern' => 'templates/basket_step_<step:(1|2|3)>'),
  'templateEmail' => array('template/email', 'pattern' => 'templates/email'),
  'template' => array('template/index', 'pattern' => 'templates/<url:\w+>'),

  // index
  'index' => array('index/index', 'pattern' => '/'),

  // search
  'search' => array('search/index', 'pattern' => 'search/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'searchPredictive' => array('search/predictive', 'pattern' => 'fast_search'),

  // xml
  'xmlExport' => array('xmlExport/index', 'pattern' => '<id:\w+>_xml', 'shouldRemember' => false),

  // info
  'info' => array('info/index', 'pattern' => '<url:[\w\-\/]+>', 'class' => 'DBRule', 'models' => array('url' => 'Info')),

  // contacts
  'contact' => array('contact/index', 'pattern' => 'contacts'),

  // sitemap
  'sitemap' => array('sitemap/index'),

  //market
  'marketCart' => array('market/cart', 'pattern' => 'market/api/cart'),
  'marketOrderAccept' => array('market/orderAccept', 'pattern' => 'market/api/order/accept'),
  'marketOrderStatus' => array('market/orderStatus', 'pattern' => 'market/api/order/status'),
  'marketWrongToken' => array('market/wrongToken', 'pattern' => 'market/api/cart/wrong-token'),

  //syncOrders
  'updateWikimart' => array('syncOrders/wikimart', 'pattern' => 'syncOrder/wikimart'),
  'updateActivizm' => array('syncOrders/activizm', 'pattern' => 'syncOrder/activizm'),

  // compare
  'compare'           => array('compare/index',      'pattern' => 'compare'),
  'compareAdd'        => array('compare/add',        'pattern' => 'compare/add'),

  'compareRemove'     => array('compare/remove',     'pattern' => '<url:compare\/remove>/<id:\d+>'),
  'compareClear'      => array('compare/clear',      'pattern' => 'compare/clear'),
  'compareClearGroup' => array('compare/clearGroup', 'pattern' => '<url:compare\/clear_group>/<id:\d+>'),

  // user
  'userRegistration' => array('user/registration', 'pattern' => 'user/registration', 'shouldRemember' => false),
  'userLogin' => array('user/login', 'pattern' => 'user/login', 'shouldRemember' => false),
  'userLogout' => array('user/logout', 'pattern' => 'user/logout', 'shouldRemember' => false),
  'userRestoreConfirmed' => array('user/restoreConfirmed', 'pattern' => 'user/restore/<code:\w+>', 'shouldRemember' => false),
  'userRestore' => array('user/restore', 'pattern' => 'user/restore', 'shouldRemember' => false),
  'userSocialLogin' => array('user/socialLogin', 'pattern' => 'user/socialLogin/<service:\w+>', 'shouldRemember' => false),
  'userSubscribe' => array('user/subscribe', 'pattern' => 'user/subscribe'),

  // userProfile
  'userProfile' => array('userProfile/profile', 'pattern' => 'user', 'shouldRemember' => false),
  'userProfileData' => array('userProfile/data', 'pattern' => 'user/data', 'shouldRemember' => false),
  'userProfileChangePassword' => array('userProfile/changePassword', 'pattern' => 'user/change_password', 'shouldRemember' => false),
  'userProfileHistoryOrders' => array('userProfile/historyOrders', 'pattern' => 'user/orders/history', 'shouldRemember' => false),
  'userProfileSocial' => array('userProfile/social', 'pattern' => 'user/social', 'shouldRemember' => false),
  'userProfileBindSocial' => array('userProfile/bindSocial', 'pattern' => 'user/bind/<service:\w+>', 'shouldRemember' => false),

  // forms
  'callback' => array('callback/index', 'pattern' => 'callback'),
  'response' => array('response/add', 'pattern' => 'add_response'),

  // order
  'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
  'orderSecondStep' => array('order/secondStep', 'pattern' => 'order_second_step'),
  'orderThirdStep' => array('order/thirdStep', 'pattern' => 'order_third_step'),

  'promoCodeApply' => array('promoCode/apply', 'pattern' => 'apply_code'),

  // basket
  'basket'  => array('basket/ajax', 'pattern' => 'basket/ajax'),
  'basketFastOrder' => array('basket/fastOrder', 'pattern' => 'basket/fastorder'),
  'basketRepeatOrder' => array('basket/repeatOrder', 'pattern' => 'basket/repeat'),

  // payment system
  'paymentCheck'   => array('payment/check',   'pattern' => 'payment/check'),
  'paymentResult'  => array('payment/result',  'pattern' => 'payment/result'),
  'paymentSuccess' => array('payment/success', 'pattern' => 'payment/success'),
  'paymentFailure' => array('payment/failure', 'pattern' => 'payment/failure'),
  'paymentCapture' => array('payment/capture', 'pattern' => 'payment/capture'),

  // favorite
  'favorite' => array('favorite/index', 'pattern' => 'favorite'),
  'favoriteMergeWithBasket' => array('favorite/mergeWithBasket', 'pattern' => 'basket/favorite_to_basket'),
  'favoriteMergeWithCompare' => array('favorite/mergeWithCompare', 'pattern' => 'favorite/favorite_to_compare'),

  // visited
  'visited' => array('visited/index', 'pattern' => 'visited'),

  // products
  'productFastOrder' => array('product/fastOrder', 'pattern' => 'fastorder/<id:\d+>'),
  'productAddThroughPopup' => array('product/addThroughPopup', 'pattern' => 'product_offer'),
  'productCategories' => array('product/categories', 'pattern' => '<partition:\w+>/brands'),
  'productCategory' => array('product/category', 'pattern' => '<partition:\w+>/brands/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productTag' => array('product/tag', 'pattern' => 'tag/<url:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productAction' => array('product/action', 'pattern' => '<partition:\w+>/catalog/actions/<action:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productVip' => array('product/vip', 'pattern' => 'bikes/catalog/vip_velosipedy/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productVitrine' => array('product/vitrine', 'pattern' => 'vitrine/<vitrine:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productIcon' => array('product/icon', 'pattern' => '<partition:\w+>/catalog/icon/<icon:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productSelection' => array('product/selection', 'pattern' => 'bikes/catalog/<page:\d+>', 'defaultParams' => array('page' => 1)),

  // db routing
  'productPartition' => array('product/partition', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition')),
  'productSection' => array('product/section', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'section' => 'ProductSection')),
  'productSectionCategory' => array('product/sectionCategory', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<section:\w+>/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'section' => 'ProductSection', 'category' => 'ProductCategory')),
  'productSectionCategoryYear' => array('product/sectionCategoryYear', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<section:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'section' => 'ProductSection', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  'productTypeCategoryYear' => array('product/typeCategoryYear', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<type:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'type' => 'ProductType', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  'productTypeCategory' => array('product/typeCategory', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/brands/<category:\w+>/<type:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'category' => 'ProductCategory', 'type' => 'ProductType')),
  'productTypeYear' => array('product/typeYear', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<type:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'type' => 'ProductType', 'year' => 'ProductYear')),
  'productType' => array('product/type', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<type:\w+>/<page:\d+>', 'models' => array('partition' => 'ProductPartition', 'type' => 'ProductType'), 'defaultParams' => array('page' => 1)),
  'productTypePopup' => array('product/typePopup', 'pattern' => 'type/<typeId:\w+>'),
  'productCollection' => array('product/collection', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/catalog/<collection:\w+>/<page:\d+>', 'models' => array('partition' => 'ProductPartition', 'collection' => 'ProductCollection'), 'defaultParams' => array('page' => 1)),
  'productCollectionCategory' => array('product/collectionCategory', 'class' => 'DBRule', 'pattern' => '<partition:\w+>/brands/<category:\w+>/<collection:\w+>/<page:\d+>', 'models' => array('partition' => 'ProductPartition', 'collection' => 'ProductCollection', 'category' => 'ProductCategory'), 'defaultParams' => array('page' => 1)),
  'productOne' => array('product/one', 'pattern' => '<partition:\w+>/<url:[\w\-]+>', 'models' => array('partition' => 'ProductPartition', 'url' => 'Product'), 'class' => 'DBRule'),

  // news
  'newsPartition' => array('news/partition', 'pattern' => '<partition:\w+>/blog/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'newsSection' => array('news/section', 'pattern' => '<partition:\w+>/blog/<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'newsOne' => array('news/one', 'pattern' => '<partition:\w+>/blog/<section:\w+>/<url:[\w\-]+>'),

  // actions
  'actionPartition' => array('action/partition', 'pattern' => '<partition:\w+>/actions'),
  'actionOne' => array('action/one', 'pattern' => 'actions/<url:[\w\-]+>'),

  // link
  'linkIndex' => array('link/index', 'pattern' => 'resources/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkSection' => array('link/section', 'pattern' => 'resources/<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkAdd' => array('link/add', 'pattern' => 'links/add'),

  // captcha
  'captchaImg' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/v/<code:\w+>'),
  'captchaRef' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/<refresh:refresh>/<code:\w+>'),

  //region
  'region' => array('region/index', 'pattern' => 'region'),
  'regionSearch' => array('region/search', 'pattern' => 'region/search'),
  'regionCancelConfirm' => array('region/cancelConfirm', 'pattern' => 'region/cancel_confirm'),

  'exportOrders' => array('exportOrder/index', 'pattern' => 'orders_export'),
  'creditSystem' => array('creditSystem/index', 'pattern' => 'credit/<creditSystemType:\w+>/<encryptedOrderId:[\w\d]+>'),

  //delivery calc
  'deliveryCalc' => array('delivery/calc', 'pattern' => 'delivery/calc'),
  'deliveryBasket' => array('delivery/basket', 'pattern' => 'delivery/basket'),
);