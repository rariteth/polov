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
 */
?>
<!-- header -->
<div style="width:100%;padding:20px 0;">

  <table style="margin:auto;" cellpadding="0" cellspacing="0" width="800" align="center">
    <tr>
      <td style="vertical-align:middle;text-align:left;padding-left:60px;width:60%">
        <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>">
          <img src="<?php echo $host?>/i/prouyut-logo.png" alt="<?php echo Utils::ucfirst($project);?>" width="76" />
        </a>
      </td>
      <td style="vertical-align:middle;text-align:right;">
        <?php foreach($phones as $phone) {?>
          <div>
            <a href="tel:<?php echo $phone->getClearPhone();?>" style="text-decoration:none;color:#939393;font-size:12px;font-weight:bold;line-height:14px;"><?php echo $phone->value?> <?php echo $phone->description?></a>
          </div>
        <?php }?>
      </td>
      <td style="color:#939393;font-size:12px;font-weight:bold;line-height:14px;padding-right:60px;padding-left:45px">
        <?php if( $workTime = ViewHelper::contact()->notice ) {?>
          <?php echo $workTime;?>
        <?php }?>
      </td>
    </tr>
  </table>

</div>
<!-- /header -->
