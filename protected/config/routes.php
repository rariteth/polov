<?php
return array(
  // template
  'templateProfileData' => array('template/profileData', 'pattern' => 'templates/<url:(personal|personal_password|personal_history)>'),
  'templateBasket' => array('template/basket', 'pattern' => 'templates/basket_step_<step:(1|2|3)>'),
  'templateEmail' => array('template/email', 'pattern' => 'templates/email'),
  'templateBonusEmail' => array('template/bonusEmail', 'pattern' => 'templates/bonus_email'),
  'template' => array('template/index', 'pattern' => 'templates/<url:\w+>'),

  'error' => array('error/error', 'pattern' => '404'),

  // index
  'index' => array('index/index', 'pattern' => '/'),

  // landing
  //'landing' => array('landing/index', 'pattern' => '<template:welcome|greeting>'),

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
  //'shop' => array('contact/shop', 'pattern' => 'shop/<url:\w+>'),

  // sitemap
  'sitemap' => array('sitemap/index'),

  //market
  /*  'marketCart' => array('market/cart', 'pattern' => 'market/api/cart'),
    'marketOrderAccept' => array('market/orderAccept', 'pattern' => 'market/api/order/accept'),
    'marketOrderStatus' => array('market/orderStatus', 'pattern' => 'market/api/order/status'),
    'marketWrongToken' => array('market/wrongToken', 'pattern' => 'market/api/cart/wrong-token'),*/

  // compare
  //'compare' => array('compare/index', 'pattern' => 'compare'),
  //'compareAdd' => array('compare/add', 'pattern' => 'compare/add'),

  //'compareRemove' => array('compare/remove', 'pattern' => '<url:compare\/remove>/<id:\d+>'),
  //'compareClear' => array('compare/clear', 'pattern' => 'compare/clear'),
  //'compareClearGroup' => array('compare/clearGroup', 'pattern' => '<url:compare\/clear_group>/<id:\d+>'),

  // user
  //'userRegistration' => array('user/registration', 'pattern' => 'user/registration', 'shouldRemember' => false),
  //'userLoginShortUrl' => array('user/loginShortUrl', 'pattern' => 'l', 'shouldRemember' => false),
  'userLogin' => array('user/login', 'pattern' => 'profile/login', 'shouldRemember' => false),
  'userLogout' => array('user/logout', 'pattern' => 'profile/logout', 'shouldRemember' => false),
  //'userRestorePasswordByHash' => array('user/restorePasswordByHash', 'pattern' => 'user/restore/<hash:\w+>', 'shouldRemember' => false),
  //'userRestore' => array('user/restore', 'pattern' => 'user/restore', 'shouldRemember' => false),
  // 'userSocialLogin' => array('user/socialLogin', 'pattern' => 'user/socialLogin/<service:\w+>', 'shouldRemember' => false),
  'userTokenRestore' => array('user/tokenRestore', 'pattern' => 'profile/getnewtoken'),
  'userTokenLogin' => array('user/tokenLogin', 'pattern' => 'profile/<token:\w+>'),// должно быть последним, т.к. ловит все на этот паттерн


  // userProfile
  //'userProfile' => array('userProfile/profile', 'pattern' => 'user', 'shouldRemember' => false),
  'userProfileData' => array('userProfile/data', 'pattern' => 'profile/data', 'shouldRemember' => false),
  //'userProfileChangePassword' => array('userProfile/changePassword', 'pattern' => 'user/change_password', 'shouldRemember' => false),
  'userProfileHistoryOne' => array('userProfile/historyOne', 'pattern' => 'profile/orders/history/<id:\d+>', 'shouldRemember' => false),
  'userProfileHistoryOrders' => array('userProfile/historyOrders', 'pattern' => 'profile/orders/history', 'shouldRemember' => false),
  'userProfileHistoryInvoicePdf' => array('userProfile/historyInvoicePdf', 'pattern' => 'profile/orders/invoice/<id:\d+>'),
  'userProfileHistoryPayOnline' => array('userProfile/historyPayOnline', 'pattern' => 'profile/orders/payonline/<id:\d+>'),
  'userProfileHistoryMoreMessages' => array('userProfile/historyMoreMessages', 'pattern' => 'profile/orders/more_messages/<id:\d+>'),
  'userProfileHistoryReadMessage' => array('userProfile/historyReadMessage', 'pattern' => 'profile/orders/read_message/<id:\d+>'),
  'userProfileHistorySendMessage' => array('userProfile/historySendMessage', 'pattern' => 'profile/orders/send_message/<id:\d+>'),
  //'userProfileSocial' => array('userProfile/social', 'pattern' => 'user/social', 'shouldRemember' => false),
  //'userProfileBindSocial' => array('userProfile/bindSocial', 'pattern' => 'user/bind/<service:\w+>', 'shouldRemember' => false),
  //'userUnsubscribe' => array('userProfile/unsubscribe', 'pattern' => 'user/unsubscribe/<hash:(.*)>'),

  // forms
  'callback' => array('callback/index', 'pattern' => 'callback'),
  'response' => array('response/add', 'pattern' => 'add_response'),
  //'partner' => ['form/formPartner', 'pattern' => 'form-partner'],
  //'provider' => ['form/formProvider', 'pattern' => 'form-provider'],

  // order
  'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
  'orderSecondStep' => array('order/secondStep', 'pattern' => 'order_second_step'),
  'orderThirdStep' => array('order/thirdStep', 'pattern' => 'order_third_step'),
  'orderPaymentProcess' => array('order/paymentProcess', 'pattern' => 'order_payment_process/<id:\d+>'),
  'orderPaymentResult' => array('order/paymentResult', 'pattern' => 'order_payment_result'),

  //'promoCodeApply' => array('promoCode/apply', 'pattern' => 'apply_code'),
  'promoCodeRequest' => array('product/requestPromoCode', 'pattern' => 'request_code'),
  'buyCheaperRequest' => array('product/requestBuyCheaper', 'pattern' => 'request_buy_cheaper'),

  // basket
  'basket' => array('basket/ajax', 'pattern' => 'basket/ajax'),
  'basketFastOrder' => array('basket/fastOrder', 'pattern' => 'basket/fastorder'),
  'basketFavoritesOrder' => array('basket/favoritesOrder', 'pattern' => 'basket/favoritesorder'),
  'basketRequest' => array('basket/request', 'pattern' => 'basket/request'),
  'basketRepeatOrder' => array('basket/repeatOrder', 'pattern' => 'basket/repeat'),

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

  // visited
  //'visited' => array('visited/index', 'pattern' => 'visited'),

  // products
  //'productFastOrder' => array('product/fastOrder', 'pattern' => 'fastorder/<id:\d+>'),
  //'productAddThroughPopup' => array('product/addThroughPopup', 'pattern' => 'product_offer'),
  //'productCategories' => array('product/categories', 'pattern' => 'brands'),
  //'productCategory' => array('product/category', 'pattern' => 'brands/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  //'productTag' => array('product/tag', 'pattern' => 'tag/<url:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  //'productSelection' => array('product/selection', 'pattern' => 'bikes/catalog/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productSale' => array('product/sale', 'pattern' => 'sale/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productNew' => array('product/new', 'pattern' => 'new/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'productHit' => array('product/hit', 'pattern' => 'hit/<page:\d+>', 'defaultParams' => array('page' => 1)),

  // db routing
  'productCatalog' => array('product/catalog', 'pattern' => 'catalog'),
  'productOne' => array('product/one', 'pattern' => '<category:\w+>/<collection:\w+>/<partition:[\w\-]+>/<url:[\w\-]+>', 'models' => array('url' => 'Product','partition' => 'ProductPartition', 'category' => 'ProductCategory', 'collection' => 'ProductCollection', ), 'class' => 'DBRule'),
  'productPartition' => array('product/partition', 'class' => 'DBRule', 'pattern' => '<partition:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition')),
  'productPartitionCountry' => array('product/partitionCountry', 'class' => 'DBRule', 'pattern' => '<partition:[\w\-]+>/<country:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('partition' => 'ProductPartition', 'country' => 'ProductCountry')),
  //'productSection' => array('product/section', 'class' => 'DBRule', 'pattern' => '<section:[\w\-]+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection')),
  //'productSectionCategory' => array('product/sectionCategory', 'class' => 'DBRule', 'pattern' => 'catalog/<section:\w+>/<category:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection', 'category' => 'ProductCategory')),
  //'productSectionCategoryYear' => array('product/sectionCategoryYear', 'class' => 'DBRule', 'pattern' => 'catalog/<section:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => 'ProductSection', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  //'productTypeCategoryYear' => array('product/typeCategoryYear', 'class' => 'DBRule', 'pattern' => 'catalog/<type:\w+>/<category:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('type' => 'ProductType', 'category' => 'ProductCategory', 'year' => 'ProductYear')),
  //'productTypeYear' => array('product/typeYear', 'class' => 'DBRule', 'pattern' => 'catalog/<type:\w+>/year/<year:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('type' => 'ProductType', 'year' => 'ProductYear')),
  //'productType' => array('product/type', 'class' => 'DBRule', 'pattern' => '<type:[\w\-]+>/<page:\d+>', 'models' => array('type' => 'ProductType'), 'defaultParams' => array('page' => 1)),
  //'productTypeCategory' => array('product/typeCategory', 'class' => 'DBRule', 'pattern' => 'brands/<category:\w+>/<type:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('category' => 'ProductCategory', 'type' => 'ProductType')),
  'productCollections' => array('product/collections', 'pattern' => 'collections/'),
  //'productCollection' => array('product/collection', 'class' => 'DBRule', 'pattern' => 'catalog/<collection:\w+>/<page:\d+>', 'models' => array('collection' => 'ProductCollection'), 'defaultParams' => array('page' => 1)),
  //'productCollectionCategory' => array('product/collectionCategory', 'class' => 'DBRule', 'pattern' => 'brands/<category:\w+>/<collection:\w+>/<page:\d+>', 'models' => array('collection' => 'ProductCollection', 'category' => 'ProductCategory'), 'defaultParams' => array('page' => 1)),

  'exportOrders' => ['exportOrder/index', 'pattern' => 'orders_export'],

  // blog
  //'blogSubscribe' => ['blog/subscribe', 'pattern' => 'blog/subscribe'],
  //'blogConfirm' => ['blog/confirm', 'pattern' => 'blog/confirm'],
  //'blog' => ['blog/index', 'pattern' => 'blog'],
  //'blogSection' => ['blog/section', 'pattern' => 'blog/<url:\w+>'],
  //'blogPost' => ['blog/post', 'pattern' => 'blog/post-<url:\w+>'],

  // news
  'newsSection' => array('news/section', 'pattern' => '<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'newsOne' => array('news/one', 'pattern' => '<section:\w+>/<url:[\w\-]+>', 'models' => array('url' => 'News'), 'class' => 'DBRule'),

  // actions
  'actionOne' => array('action/one', 'pattern' => 'actions/<url:[\w\-]+>'),

  'locationSetByAddress' => ['location/setByAddress', 'pattern' => 'location/address'],
  'locationConfirmed' => ['location/confirm', 'pattern' => 'location/confirm'],

  // link
  'linkIndex' => array('link/index', 'pattern' => 'resources/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkSection' => array('link/section', 'pattern' => 'resources/<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1)),
  'linkAdd' => array('link/add', 'pattern' => 'links/add'),

  // captcha
  'captchaImg' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/v/<code:\w+>'),
  'captchaRef' => array('index/captcha', 'pattern' => '<model:\w+>/captcha/<refresh:refresh>/<code:\w+>'),

  'oboimaApiOrder' => ['oboimaApi/order', 'pattern' => 'api/order'],
  'oboimaApiInvoice' => ['oboimaApi/invoice', 'pattern' => 'api/invoice'],
  'oboimaApiMessage' => ['oboimaApi/message', 'pattern' => 'api/message'],
  //'oboimaApiMoreMessages' => ['oboimaApi/moreMessages', 'pattern' => 'api/more_messages/<orderId:\d+>'],
  'oboimaApiManagers' => ['oboimaApi/managers', 'pattern' => 'api/managers'],
  'oboimaApiToken' => ['oboimaApi/token', 'pattern' => 'api/token'],
  'oboimaApiUserCreate' => ['oboimaApi/userCreate', 'pattern' => 'api/user/create'],
  'oboimaApiUserUpdate' => ['oboimaApi/userUpdate', 'pattern' => 'api/user/update'],

  //'popup' => array('popup/popup', 'pattern' => 'popup/<popup:\w+>'),

  //region
  /*  'region' => array('region/index', 'pattern' => 'region'),
    'regionSearch' => array('region/search', 'pattern' => 'region/search'),
    'regionCancelConfirm' => array('region/cancelConfirm', 'pattern' => 'region/cancel_confirm'),*/

  //'creditSystem' => array('creditSystem/index', 'pattern' => 'credit/<creditSystemType:\w+>/<encryptedOrderId:[\w\d]+>'),


    'xmlUserCreate' => ['oboimaXmlTest/<action>', 'pattern' => 'xt/<action:.+>'],
);
