<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="ru"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang="ru"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang="ru"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="ru"> <!--<![endif]-->

<?php
/**
 * @var FController $this
 * @var string $content
 */
?>

<?php $this->renderPartial('/layouts/head');?>

<body<?php $this->renderOverride('_body_attributes');?>>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-54WGKZ"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<?php $this->widget('FlashMessageWidget')?>

<div id="structure">

  <?php $this->renderOverride('header');?>

  <div id="content">
    <?php echo $content; ?>
  </div>

</div>

<!-- теги ремаркетинга !-->
<?php echo join(PHP_EOL, $this->marketingTags) ?>
<!--/теги ремаркетига !-->

<?php $this->renderOverride('footer');?>
</body>
</html>