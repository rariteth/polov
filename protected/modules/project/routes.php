<?php
return [
  'projectIndex' => ['project/index', 'pattern' => 'projects'],
  'projectSection' => ['project/section', 'pattern' => 'projects/<sectionUrl>/<page:\d+>', 'defaultParams' => ['page' => 1]],
  'projectOne' => ['project/one', 'pattern' => 'project/<url>/<page:\d+>', 'defaultParams' => ['page' => 1]]
];