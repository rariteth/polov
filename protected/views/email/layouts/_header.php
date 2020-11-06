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
<div style="width:100%;padding:20px 0; border-bottom: 1px solid #cfcfcf">

  <table style="margin:auto;" cellpadding="0" cellspacing="0" width="1214" align="center">
    <tr>
      <td style="vertical-align:middle;text-align:left;width:60%">
        <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>">
          <img src="<?php echo $host?>/i/email/polov-logo.png" alt="<?php echo Utils::ucfirst($project);?>" width="292" />
        </a>
      </td>
      <?php foreach($phones as $phone) {?>
        <td style="vertical-align:middle;text-align:right;">
          <div>
            <a href="tel:<?php echo $phone->getClearPhone();?>" style="text-decoration:none;color:#595959;font-size:16px;font-weight:bold;line-height:18px;"><?php echo $phone->value?> <?php echo $phone->description?></a>
          </div>
        </td>
      <?php }?>
      <?php foreach($emails as $email) {?>
        <td style="vertical-align:middle;text-align:right;">
          <div>
            <a href="mailto:<?php echo $email->value?>" style="display:inline-block;text-decoration:none;color:#595959;font-size:16px;font-weight:bold;line-height:24px;border-bottom:2px dotted #c4c4c4;" target="_blank"><?php echo $email->value?></a>
          </div>
        </td>
      <?php }?>
    </tr>
  </table>

</div>
<!-- /header -->
