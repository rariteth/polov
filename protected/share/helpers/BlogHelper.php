<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BlogHelper
{
  const CACKLE_WIDGET_ID = '47162';

  public static function commentChannel($id, $channel = 'blog-post')
  {
    return $channel . '-' . $id;
  }
}