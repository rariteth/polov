<?php
/**
 * @var array $structureTree
 * @var $index
 * @var array $selected
 */
?>

<fieldset>
  <div style="margin-bottom: 10px">
    <select name="structure[partition][<?php echo $index?>]" id="partition<?php echo $index?>" class="form-control">
      <?php foreach($structureTree as $item) {?>
        <option value="<?php echo $item['id']?>"><?php echo $item['text'];?></option>
      <?php }?>
    </select>
  </div>

  <div style="margin-bottom: 10px">
    <select name="structure[section][<?php echo $index?>]" id="section<?php echo $index?>" class="form-control">
      <option value="" data-available-with="*"></option>
      <?php foreach($structureTree as $item) {?>
        <?php foreach($item['children'] as $item2) {?>
          <option value="<?php echo $item2['id']?>" data-available-with="<?php echo $item['id'];?>"><?php echo $item2['text'];?></option>
        <?php }?>
      <?php }?>
    </select>
  </div>

  <select name="structure[type][<?php echo $index?>]" id="type<?php echo $index?>" class="form-control">
    <option value="" data-available-with="*"></option>
    <?php foreach($structureTree as $item) {?>
      <?php foreach($item['children'] as $item2) {?>
        <?php foreach($item2['children'] as $item3) {?>
          <option value="<?php echo $item3['id']?>" data-available-with="<?php echo $item2['id'];?>"><?php echo $item3['text'];?></option>
        <?php }?>
      <?php }?>
    <?php }?>
  </select>
</fieldset>

<script type="text/javascript">

  document.addEventListener('DOMContentLoaded', function() {
    $("#section<?php echo $index?>").chainedTo("#partition<?php echo $index?>");
    $("#type<?php echo $index?>").chainedTo("#partition<?php echo $index?>,#section<?php echo $index?>");

    var selected = <?php echo json_encode($selected)?>;
    for(var i in selected)
    {
      $("#"+i+"<?php echo $index?>").val(selected[i]).change();
    }
  });
</script>
