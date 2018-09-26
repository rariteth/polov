<head>
  <?php /*антисоветник*/?>
  <script type="text/javascript" src="https://goodmod.ru/api.js"></script>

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
