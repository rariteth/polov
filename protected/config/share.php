<?php
return array(
  'aliases' => array(
    'share' => 'frontend.share',
    'ext' => 'frontend.extensions',
    'nestedset' => 'frontend.extensions.nested-set-behavior',
  ),

  'preload' => array(
    'log',
  ),

  'import' => array(
    'share.*',
    'share.exception.*',
    'share.behaviors.*',
    'share.components.dao.*',
    'share.formatters.*',
    'share.helpers.*',
    'share.validators.*',
    'share.currency.*',
    'share.components.SActiveRecord'
  ),

  'components' => array(
    'format' => array(
      'class' => 'frontend.share.formatters.SFormatter',
      'datetimeFormat' => 'd.m.Y H:i:s',
      'dateFormat'     => 'd.m.Y',
      'timeFormat'     => 'H:i:s',
      'numberFormat'   => array(
        'decimals'          => 0,
        'decimalSeparator'  => ',',
        'thousandSeparator' => ' '
      )
    ),

    'phpThumb' => array(
      'class' => 'ext.phpthumb.EPhpThumb',
      'options' => array(
        'jpegQuality' => '85',
      ),
    ),

    'notification' => array(
      'class' => 'frontend.share.SNotification',
    ),

    'dbGeoIp' => require($globalConfig->frontendConfigPath.'/db_geo_ip.php')
  ),
);