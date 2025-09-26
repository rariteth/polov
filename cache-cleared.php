<?php
namespace app\\controllers;

use Yii;
use yii\\web\\Controller;

class CacheController extends Controller
{
    public function actionClearCache()
    {
        // Очистка всего кэша
        Yii::$app->cache->flush();

        // Вывод сообщения о результате
        return $this->render('cache-cleared', [
            'message' => 'Кэш успешно очищен!',
        ]);
    }
}
?>

<!-- cache-cleared.php -->
<h1>Очистка кэша</h1>
<p><?= htmlspecialchars($message) ?></p>