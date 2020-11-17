<?php
return [
  // news
  'newsSection' => array('news/section', 'pattern' => '<section:\w+>/<page:\d+>', 'defaultParams' => array('page' => 1), 'models' => array('section' => \argilla\modules\news\models\NewsSection::class), 'class' => 'DBRule'),
  'newsOne' => array('news/one', 'pattern' => '<section:\w+>/<url:[\w\-]+>', 'models' => array('url' => \argilla\modules\news\models\News::class), 'class' => 'DBRule'),
];