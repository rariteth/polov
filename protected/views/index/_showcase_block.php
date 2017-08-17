<?php if( $this->getShowCase()->isNotEmpty() ) {?>
  <div class="wrapper text-center">
    <div class="h1 thin m15">Хиты <span class="bb">продаж</span></div>
  </div>

  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php }?>