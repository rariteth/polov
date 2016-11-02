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
    'share.currency.*'
  ),

  'components' => array(
    'format' => array(
      'class' => 'share.formatters.SFormatter',
      'datetimeFormat' => 'd.m.Y H:i:s',
      'dateFormat'     => 'd.m.Y',
      'timeFormat'     => 'H:i:s',
      'numberFormat'   => array(
        'decimals'          => 0,
        'decimalSeparator'  => ',',
        'thousandSeparator' => ' ')
    ),

    'phpThumb' => array(
      'class' => 'ext.phpthumb.EPhpThumb',
      'options' => array(
        'jpegQuality' => '85',
      ),
    ),

    'email' => array(
      'class'    => 'ext.email.Email',
      'delivery' => 'php',
    ),

    'notification' => array(
      'class' => 'share.SNotification',
    ),

    'dbGeoIp' => array(
      'class'            => 'system.db.CDbConnection',
      //'connectionString' => 'sqlite:/usr/local/share/geoip/sng.sqlite3',
      'connectionString' => 'sqlite:/usr/www/sportiv16-tatarinov/sng.sqlite3',
      'charset'          => 'utf8',
    ),

  ),
);