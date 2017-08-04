<?php
/**
 * @var CController $this
 *
 * @var Email $sender
 * @var string $subject
 * @var string $host
 * @var string $project
 * @var string $content
 * @var ContactField[] $emails
 * @var ContactField $email
 * @var ContactField[] $phones
 * @var ContactField $phone
 *
 * @var string $login
 * @var string $email
 * @var string $name
 * @var string $password
 */
?>

Успешная автоматическая регистрация на сайте <?php echo $project?>.</br>
Ваш лонин: <?php echo $login;?></br>
Пароль: <?php echo $password;?></br>

<?php $url = $host.'/user/login/'?>
Ссылка авторизации <a href="<?php echo $url?>"><?php echo $url?></a></br>
