<?php
/**
 * @var string $active
 */
$tabs = [
  'export' => [
    'label' => 'Экспорт',
    'url' => $this->createUrl('productExport/export'),
  ],
  'import' => [
    'label' => 'Импорт',
    'url' => $this->createUrl('productImport/import'),
  ],
  'importSections' => [
    'label' => 'Импорт (массовая привязка разделов)',
    'url' => $this->createUrl('productImportSections/import'),
  ],
  'importGSheets' => [
    'label' => 'Импорт из Google Таблицы',
    'url' => $this->createUrl('productImportGSheets/import'),
  ],
  'importImages' => [
    'label' => 'Импорт изображений',
    'url' => $this->createUrl('productImportImages/import'),
  ],
]
?>
<ul class="nav nav-tabs">
  <?php foreach($tabs as $tabId => $tab) { ?>
    <?php if( $tabId == $active ) { ?>
      <li class="active"><a href="<?php echo $tab['url'] ?>" aria-expanded="true"><?php echo $tab['label']; ?></a></li>
    <?php } else { ?>
      <li class=""><a href="<?php echo $tab['url'] ?>" aria-expanded="false"><?php echo $tab['label']; ?></a></li>
    <?php } ?>
  <?php } ?>
</ul>