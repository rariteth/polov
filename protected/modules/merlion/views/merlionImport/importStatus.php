<?php
$dispatcher = new \argilla\core\process\component\ProcessDispatcher();
if( $procInfo = $dispatcher->getProcess('merlionImport') )
{
  $this->widget(\argilla\core\process\widget\ProcessWidget::class, ['processName' => $procInfo->getName()]);
  //echo $procInfo->getTextStatus();
}
