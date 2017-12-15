<?php
/**
 * @var array $disabled
 * @var array $enabled
 */
?>

<?php if(!empty($disabled)) { ?>
<h1> Следущие сеты были выключены, т.к. имеют в своём составе товары не в наличии:</h1>

<?php foreach ($disabled as $link) { ?>
  <br>
  <a href="<?php echo $link ?>"><?php echo $link ?></a>
<?php } ?>
<?php } ?>

<?php if(!empty($enabled)) { ?>
  <h1> Следущие сеты были включены, т.к. имеют все товары в наличии:</h1>

  <?php foreach ($enabled as $link) { ?>
    <br>
    <a href="<?php echo $link ?>"><?php echo $link ?></a>
  <?php } ?>
<?php } ?>
