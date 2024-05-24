<fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
  <legend class="filter__group-caption js-toggle-spoiler">
    Раздел
  </legend>
  <div class="filter__group-body js-spoiler-body">
    <ul class="">
      <?php foreach($menu as $item) {?>
        <li><label class=""><a href="<?=$this->curcity['url']?><?php echo CHtml::normalizeUrl($item['url'])?>"><?php echo $item['label'];?></a></label></li>
      <?php }?>
    </ul>
  </div>
</fieldset>