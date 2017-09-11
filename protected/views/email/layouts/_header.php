<?php
/**
 * @var CController|MailRenderBehavior|CommonBehavior $this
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
<div style="width:100%;background:#fff;padding:8px 0 5px;border-bottom: 1px solid #c5c5c5">

  <table style="margin:auto;" cellpadding="0" cellspacing="0" width="800" align="center">
    <tr>
      <td style="padding-left: 27px; vertical-align:middle;text-align:left; width: 40%">
        <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>" target="_blank">
          <img src="<?php echo $host?>/i/email/logo.png" alt="<?php echo Utils::ucfirst($project);?>" style="vertical-align: middle;" />
        </a>
      </td>
      <td style="vertical-align:middle;text-align:right;">
        <table>
          <tr>
            <td>
              <img src="<?php echo $host?>/i/email/phone-icon.png" alt="" style="margin-right: 5px; vertical-align: middle;" />
            </td>
            <td>
              <?php foreach($phones as $phone) {?>
                <?php $phone->renderPhone(['style' => 'text-decoration:none;color:#4f4f4f;font-size: 17px;font-weight: bold;'])?><br />
              <?php }?>
            </td>
          </tr>
        </table>
      </td>
      <td style="padding-right: 27px; text-align: right">
        <table>
          <tr>
            <td style="width: 100%; text-align: right">
              <img src="<?php echo $host?>/i/email/time-icon.png" alt="" style="margin-right: 5px; vertical-align: middle;" />
            </td>
            <td style="white-space: nowrap;">
              <?php if( $headerContacts = $this->getHeaderContacts() ) {?>
                <?php echo $headerContacts->notice;?>
              <?php }?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

</div>
<!-- /header -->