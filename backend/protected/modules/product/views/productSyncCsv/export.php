<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BProductSyncCsvController $this
 * @var string $url Ссылка на файл экспорта
 * @var string $file Имя файла
 */
?>

<div id="product-export">
  <h1>Экспорт файла <?php echo $file ?></h1>

  <p v-if="isCompleted">Скачать файл <a href="<?php echo $url?>" ><?php echo $url ?></a></p>

  <p v-else="isCompleted">Подождите. Идет подготовка файла.
    <span v-if="lastUpdated">Время последнего обновления: {{lastUpdated}}</span>
    <a href="#" v-on:click.prevent="refresh"> Обновить </a>
  </p>

</div>

<script type="text/javascript">
  var exp = new Vue({
    el: '#product-export',
    data: {
      isCompleted: false,
      isRequest: false,
      lastUpdated: null,

      url: '<?php echo $this->createUrl('exportStatus') ?>',
      file: '<?php echo $file?>',

    },
    created: function() {
      this.refresh();
      setInterval(this.refresh, 30000);
    },
    methods: {

      refresh: function() {
        if(this.isCompleted || this.isRequest) {
          return false;
        }

        this.isRequest = true;
        var self = this;
        $.ajax({
          url: self.url,
          data: {
            file: self.file,
          },
          dataType: 'json',
          success: function(data) {
            if(data.status == 'complete') {
              self.isCompleted = true;
            }
          },
        });
        this.isRequest = false;

        var date = new Date();
        this.lastUpdated = ''
          + date.getFullYear()
          + '-' + date.getMonth()
          + '-' + date.getDate()
          + ' ' + date.getHours()
          + ':' + date.getMinutes()
          + ':' + date.getSeconds();

      },
    },
  });
</script>


