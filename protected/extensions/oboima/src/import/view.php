<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
?>
<div class="page-header">
  <h3>Импорт данных</h3>
</div>

<table class="table table-striped">
  <tr>
    <td width="200dp"><b>Импорт данных товаров:</b></td>
    <td>
      <div class="button-import-product">
        <?php
        $this->widget('BButton', [
          'type' => 'primary',
          'label' => 'Начать',
          'htmlOptions' => [
            'name' => 'action',
            'value' => 'index',
            'class' => 'btn-flat',
          ],
          'url' => $this->createUrl('/import/startImportProduct'),
        ]);
        ?>
      </div>
      <?php
      $this->widget(\argilla\core\process\widget\ProcessWidget::class, [
        'processName' => 'ImportProduct',
        'dependedBlockCssClass' => 'button-import-product',
      ]);?>

    </td>
  </tr>
  <tr>
    <td><b>Импорт данных коллекций:</b></td>
    <td>
      <div class="button-import-collection">
        <div class="button-import-collection">
          <?php
          $this->widget('BButton', [
            'type' => 'primary',
            'label' => 'Начать',
            'htmlOptions' => [
              'name' => 'action',
              'value' => 'index',
              'class' => 'btn-flat ',
            ],
            'url' => $this->createUrl('/import/startImportCollection'),
          ]);
          ?>
        </div>
      </div>
      <?php
      $this->widget(\argilla\core\process\widget\ProcessWidget::class, [
        'processName' => 'ImportCollection',
        'dependedBlockCssClass' => 'button-import-collection',
      ]);?>
    </td>
  </tr>
</table>
<div>После запуска импорта происходит обновление фильтров сайта и XML фида для Yandex. Общее время выполнения <b>~15 минут</b>.</div>

  <div class="button-block">
  </div>

<?php /*
<h4>Отчет</h4>
<table class="table">
  <thead>
  <tr>
    <th>#</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Username</th>
  </tr>
  </thead>
  <tbody>
  <tr>
    <td>1</td>
    <td>Mark</td>
    <td>Otto</td>
    <td>@mdo</td>
  </tr>
  <tr>
    <td>2</td>
    <td>Jacob</td>
    <td>Thornton</td>
    <td>@fat</td>
  </tr>
  <tr>
    <td>3</td>
    <td>Larry</td>
    <td>the Bird</td>
    <td>@twitter</td>
  </tr>
  </tbody>
</table>
 */?>




