<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BCommandController $this
 * @var BCommand $model
 * @var $form BActiveForm
 */
?>

<div id="command">
  <?php
  $form = $this->beginWidget('BActiveForm', ['id' => $model->getFormId()]);
  $this->renderPartial('//_form_buttons', ['model' => $model]);
  echo $form->errorSummary($model);
  echo $form->renderRequire();
  ?>
  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <tr>
      <th><?php echo CHtml::activeLabel($model, 'name') ?></th>
      <td>
        <?php echo CHtml::activeTextField($model, 'name') ?>
      </td>
    </tr>

    <tr>
      <th><?php echo CHtml::activeLabel($model, 'handler') ?></th>
      <td>
        <?php echo CHtml::activeDropDownList($model, 'handler', ['-' => 'Не выбрано'] + $model::listHandlers(), ['v-model' => 'model.handler']) ?>
      </td>
    </tr>

    <tr v-if="!isNewRecord">
      <th>Стaтус</th>
      <td>
        <a v-if="isReady" v-on:click.prevent="run" href="#">Выполнить</a>
        <span v-else>{{statusName}}</span>
      </td>
    </tr>

    <tr v-if="isImport && isNewRecord">
      <th>Файл</th>
      <td><?php echo CHtml::fileField('BCommand[file]') ?></td>
    </tr>

    <tr v-if="model.fileurl !== ''">
      <th>Файл</th>
      <td>
        <a v-bind:href="model.fileurl" target="_blank">{{model.fileurl}}</a>
      </td>
    </tr>

    </tbody>

  </table>

  <?php $this->endWidget() ?>

</div>

<script type="text/javascript">
  var command = new Vue({
    el: '#command',
    data: {

      url: '<?php echo $this->createUrl('run', ['id' => $model->id]) ?>',
      model: {
        id: '<?php echo $model->id ?>',
        name: '<?php echo $model->name ?>',
        handler: '<?php echo $model->handler ?>',
        status: <?php echo $model->status ?>,
        parameters: '<?php echo json_encode($model->parameters) ?>',
        fileurl: '<?php echo $model->file->isExist() ? $model->file->getFileUrl() : null ?>',
      },

      statuses: <?php echo json_encode(BCommand::listStatus())?>,
    },
    computed: {
      isNewRecord: function() {
        return this.model.id === '';
      },
      isReady: function() {
        return this.model.status === 1 && !this.isNewRecord;
      },
      isImport: function() {
        if( this.model.handler.indexOf('Import') >= 0 ) {
          return true;
        }
        return false;
      },
      statusName: function() {
        return this.statuses[this.model.status];
      },
    },
    methods: {
      run: function(){
        var self = this;

        var updater = function() {
          $.ajax(self.url, {
            method: 'POST',
            dataType: 'json',
          }).done(function(response) {
            self.model.status = response.status;

            if(response.fileurl !== undefined)
              self.model.fileurl = response.fileurl;

          }).fail(function(xhr, status, error) {
            console.log(status);
            console.log(error);
          });
        }
        updater();
        setInterval(updater, 5000);

        /*
        $.ajax(this.url, {
          method: 'POST',
          dataType: 'json',
        }).done(function(response) {
          self.model.status = response.status;

        }).fail(function(xhr, status, error) {
          console.log(status);
          console.log(error);
        });
        */
      },
    },
  });

</script>