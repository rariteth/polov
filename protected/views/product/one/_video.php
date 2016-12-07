<?php
/**
 * @var ProductController $this
 * @var ProductVideo[] | array $videos Видеоролики
 */
?>
<?php if(!empty($videos)) { ?>
  <section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="video">
    <div class="wrapper">
      <div class="level-1-paddings">
        <div class="h3 bb half-m mobile-m0 mobile-toggler--caption">Видео по теме</div>
      </div>
    </div>

    <div class="mobile-toggler--body">
      <div class="level-1-paddings video-list">

        <?php foreach($videos as $video) { ?>
          <div class="video-block <?php echo $video->type ?>">
            <div class="video">
              <a
                href="//www.youtube.com/watch?v=<?php echo $video->getVideoId() ?>"
                class="video--preview-link js-zoom"
                style="background-image: url(<?php echo $video->getScreenshoot('maxresdefault') ?>)"
                ></a>
            </div>
          </div>
        <?php } ?>
      </div>

    </div>
  </section>
<?php } ?>