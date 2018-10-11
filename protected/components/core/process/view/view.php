<?php
/**
 * @var \argilla\core\process\component\IProcessStatus[] $runningProcessList
 * @var \argilla\core\process\component\IProcessStatus[] $brakingProcessList
 * @var \argilla\core\process\ProcessDispatcherController $this
 */
?>
<div class="box">
  <div class="box-header with-border">
    <h3 class="box-title">Запущенные процессы</h3>
  </div>
  <div class="box-body">
    <table class="table table-bordered">
      <tbody><tr>
        <th style="width: 10px">#</th>
        <th>Task</th>
        <th>Progress</th>
      </tr>
      <?php foreach($runningProcessList as $key =>  $process) {?>
        <tr>
          <td><?php echo $key+1?>.</td>
          <td><?php echo $process->getDescription() ? $process->getDescription() : $process->getName()?></td>
          <td>
            <?php if( $process instanceof \argilla\core\process\component\ProgressProcessStatus) {?>
              <?php $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, ['processName' => $process->getName()])?>
            <?php } else if($process instanceof \argilla\core\process\component\ProcessStatus) {?>
              <?php $this->widget(\argilla\core\process\widget\ProcessWidget::class, ['processName' => $process->getName()])?>
            <?php }?>
          </td>
        </tr>
      <?php }?>

      </tbody></table>
  </div>
</div>

<?php if( !empty($brakingProcessList) ) {?>

  <div class="box">
    <div class="box-header with-border">
      <h3 class="box-title">Прерванные процессы</h3>
    </div>
    <div class="box-body">
      <table class="table table-bordered">
        <tbody>
        <tr>
          <th style="width: 10px">#</th>
          <th>Task</th>
          <th>Time</th>
        </tr>
        <?php foreach($brakingProcessList as $key => $process) {?>
          <tr>
            <td><?php echo $key+1?>.</td>
            <td><?php echo $process->getDescription() ? $process->getDescription() : $process->getName()?></td>
            <td>
              <?php echo $process->getChangedTime()->format('Y.m.d H:i:s');?>
            </td>
          </tr>
        <?php }?>

        </tbody></table>
    </div>
  </div>

<?php }?>
