<head>
  <meta charset="utf-8" />
  <title><?php echo Yii::app()->meta->title;?></title>
  <?php echo Yii::app()->meta->custom;?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <base href="<?php echo Yii::app()->homeUrl?>" />
  <link rel="icon" type="image/png" href="/favicon.png" />
  <link rel="mask-icon" href="fav.svg" color="blue">
  <link rel="icon" type="image/svg+xml" href="fav.svg">

  <?php if( $canonicalUrl = Yii::app()->controller->getCanonicalUrlManager()->getUrl() ) echo CHtml::linkTag("canonical", null, $canonicalUrl);?>

  <?php Yii::app()->css->head('critical.css', 1)?>
  <?php Yii::app()->css->render()?>
  <?php Yii::app()->clientScript->registerScriptFile('/js/events.handlers.js')?>

  <script>(function () { var widget = document.createElement('script'); widget.dataset.pfId = 'b4f18c70-1712-4868-9a5a-f736c54b00b4'; widget.src = 'https://widget.profeat.team/script/widget.js?id=b4f18c70-1712-4868-9a5a-f736c54b00b4&now='+Date.now(); document.head.appendChild(widget); })()</script>
  
</head>
