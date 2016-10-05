<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package
 */

/**
 * Interface CackleReviewsInterface
 * @property CackleReviewInterface[] $content
 * @property integer $size
 * @property integer $number
 * @property array $sort
 * @property integer $totalPages
 * @property integer $numberOfElements
 * @property boolean $firstPage
 * @property boolean $lastPage
 */
interface CackleReviewsInterface
{
}

/**
 * Interface CackleReviewInterface
 * @property integer $id
 * @property integer $siteId
 * @property integer $scoreId
 * @property integer $sum
 * @property integer $count
 * @property integer $stars
 * @property integer $up
 * @property integer $down
 * @property string $dignity
 * @property string $lack
 * @property string $comment
 * @property CackleAuthorInterface $author
 * @property CackleAnonymInterface $anonym
 * @property string $ip
 * @property integer $created
 * @property string $modified
 * @property string $status
 * @property CackleChanelInterface $chan
 */
interface CackleReviewInterface
{

}


/**
 * Interface CackleAuthorInterface
 * @property integer $id
 * @property string|null $email
 * @property string $name
 * @property string $avatar
 * @property string $www
 * @property string $provider
 * @property string $extWww
 * @property string $openId
 * @property boolean $verify
 * @property boolean $notify
 * @property boolean $accountId
 * @property boolean $token
 * @property boolean $signature
 * @property boolean $avatarSrc
 */
interface CackleAuthorInterface
{

}


/**
 * Interface CackleAnonymInterface
 * @property integer $id
 * @property string $name
 * @property string $email
 * @property string $hash
 */
interface CackleAnonymInterface
{

}


/**
 * Interface CackleCommentsInterface
 * @property CackleCommentInterface[] $content
 * @property integer $size
 * @property integer $number
 * @property array $sort
 * @property integer $totalPages
 * @property integer $numberOfElements
 * @property boolean $firstPage
 * @property boolean $lastPage
 */
interface CackleCommentsInterface
{

}

/**
 * Interface CackleCommentInterface
 * @property integer $id
 * @property integer $siteId
 * @property integer $siteForumId
 * @property integer $sitePageId
 * @property CackleChanelInterface $chan
 * @property string $message
 * @property integer $rating
 * @property string $status
 * @property integer $created
 * @property CackleAuthorInterface $author
 * @property CackleAnonymInterface $anonym
 * @property string $ip
 * @property string $userAgent
 * @property string $modified
 */
interface CackleCommentInterface
{

}

/**
 * Interface CackleChanelInterface
 * @property integer $id
 * @property string $channel
 * @property string $url
 * @property string $title
 * @property string $ip
 * @property integer $modified
 */
interface CackleChanelInterface
{

}
