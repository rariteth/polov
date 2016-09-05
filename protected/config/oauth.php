<?php
return array(
  'facebook' => array(
    // register your app here: https://developers.facebook.com/apps/
    'class' => 'FacebookOAuthService',
    'client_id' => '580219535520118',
    'client_secret' => '7736e553cf72adc5cfa31cd0cc99cc30',
    'scope' => 'email,user_birthday'
  ),
  'vkontakte' => array(
    // register your app here: https://vk.com/editapp?act=create&site=1
    'class' => 'VKontakteOAuthService',
    'client_id' => '5618041',
    'client_secret' => 'itTFbnzAlKLO7zDvKdpT',
    'scope' => 'email'
  )
);