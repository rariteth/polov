<head>
  <?php /*антисоветник*/?>
  <script> (function(d) {var ref=d.getElementsByTagName('script')[0];var js, jsId='c55a3446ac41a4624afb025c0efe574a';if (d.getElementById(jsId)) return;js=d.createElement('script');js.id=jsId;js.async=true;js.src='https://apps.azhelp.ru/connect?ts='+escape(Math.round(+new Date()/1000))+'&id='+escape(jsId)+'&e='+escape(document.characterSet)+'&d='+escape(window.location.href)+'&b='+escape(window.navigator.userAgent);ref.parentNode.insertBefore(js, ref);}(document)); </script>

  <meta charset="utf-8" />
  <title><?php echo Yii::app()->meta->title;?></title>
  <?php echo Yii::app()->meta->custom;?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <base href="<?php echo Yii::app()->homeUrl?>" />
  <link rel="icon" type="image/png" href="/favicon.png" />

  <?php if( $canonicalUrl = Yii::app()->controller->getCanonicalUrlManager()->getUrl() ) echo CHtml::linkTag("canonical", null, $canonicalUrl);?>

  <?php echo CHtml::linkTag("stylesheet", null, Yii::app()->assetManager->publish(GlobalConfig::instance()->rootPath.'/i/style').'/css/st.css');?>

  <script src="//yastatic.net/share2/share.js"></script>
</head>
