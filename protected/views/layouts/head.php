<head>
  <meta charset="utf-8" />
  <title><?php echo Yii::app()->meta->title;?></title>
  <?php echo Yii::app()->meta->custom;?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <base href="<?php echo Yii::app()->homeUrl?>" />

  <?php echo CHtml::linkTag("canonical", null, Yii::app()->controller->getCanonicalUrlManager()->getUrl());?>

  <!--[if lt IE 9]>
    <script src="js/html5msie/html5shiv-printshiv.js"></script>
    <script src="js/html5msie/respond.js"></script>
  <![endif]-->

  <?php echo CHtml::linkTag("stylesheet", null, Yii::app()->assetManager->publish(GlobalConfig::instance()->rootPath.'/i/style').'/css/st.css');?>

  <!-- Google Tag Manager -->
  <script type="text/javascript">
    var dataLayer = [<?php echo Yii::app()->tagmanager->toJson() ?>];
  </script>
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-54WGKZ');</script>
  <!-- End Google Tag Manager -->

  <script>
    (function() { "use strict";
      window.IS_MOBILE = navigator.userAgent.match(/(iPad)|(iPhone)|(iPod)|(android)|(webOS)/i) != null;
      window.IS_DESKTOP = !IS_MOBILE;
      window.IS_IOS = (navigator.userAgent.match(/(iPad|iPhone|iPod)/g) ? true : false);
      window.IS_IE = navigator.appVersion.indexOf("MSIE") !== -1 || navigator.userAgent.match(/Trident.*rv[ :]*11\./);
      window.IS_IE8 = navigator.appVersion.indexOf("MSIE 8") !== -1;

      var HTML = document.documentElement;

      if ( HTML.classList ) {
        HTML.classList.remove("no-js");

        if (IS_MOBILE) HTML.classList.add("is-mobile");
        if (IS_DESKTOP) HTML.classList.add("is-desktop");
        if (IS_IOS) HTML.classList.add("is-ios");
        if (IS_IE) HTML.classList.add("is-ie");
        if (IS_IE8) HTML.classList.add("is-ie8");
      }
    })();
  </script>
</head>