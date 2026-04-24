<!DOCTYPE html>
<?php
// 1. SETUP VARIABLES
$url = Yii::$app->params['mainUrl'];
$fullurl = Yii::$app->params['mainUrlFull'];

if (isset($emailtxt)) {
    $subject = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_subject);
    $brief = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_brief);
    $content = $emailtxt->text;
} else {
    $subject = "Account Suspended";
    $brief = "Your account is locked.";
    $content = "You have been locked out."; 
}

// Replacements
$content = str_replace('[[sitename]]', Yii::$app->params['siteName'], $content);
$content = str_replace('../../uploads/emails/uploads', $fullurl.'uploads/emails/uploads', $content);

if (isset($userinfo)) {
    $content = str_replace('[[name]]', $userinfo->name, $content);
    $content = str_replace('[[lastname]]', $userinfo->lastname, $content);
}
?>
<html>

<head>
    <title><?= $subject ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
    body,
    table,
    td,
    a {
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
    }

    table,
    td {
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
    }

    img {
        border: 0;
        height: auto;
        line-height: 100%;
        outline: none;
        text-decoration: none;
    }

    body {
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    @media screen and (max-width: 525px) {
        .wrapper {
            width: 100% !important;
            max-width: 100% !important;
        }

        .section-padding {
            padding: 50px 15px 50px 15px !important;
        }
    }
    </style>
</head>

<body style="margin: 0 !important; padding: 0 !important;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td bgcolor="#FFFFFF" align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 500px;"
                    class="wrapper">
                    <tr>
                        <td align="center" valign="top" style="padding: 15px 0;">
                            <a href="<?= $fullurl ?>" target="_blank">
                                <img alt="Logo" src="<?= $fullurl ?>images/logo_email.png" width="150"
                                    style="display: block; font-family: Helvetica, Arial, sans-serif;" border="0">
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor="#ffffff" align="center" style="padding: 15px 15px 70px 15px;" class="section-padding">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 500px;">
                    <tr>
                        <td align="center"
                            style="font-family: Helvetica, Arial, sans-serif; color: #333333; padding-bottom: 20px;">
                            <?= $content ?>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding-bottom: 20px;">
                            <div style="
                                background-color: #450a0a; 
                                color: #ffffff;
                                border-radius: 6px; 
                                padding: 30px 20px; 
                                width: 85%; 
                                margin: 0 auto;
                                text-align: center;
                                box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                            ">
                                <p style="margin: 0; font-size: 40px;">🔒</p>
                                <h2
                                    style="margin: 10px 0; color: #ffffff; font-family: Helvetica, Arial, sans-serif; text-transform: uppercase; letter-spacing: 1px;">
                                    Access Denied
                                </h2>
                                <p
                                    style="margin: 10px 0; color: #fecaca; font-size: 16px; font-family: Helvetica, Arial, sans-serif;">
                                    <strong>Status: 3 / 3 Strikes</strong>
                                </p>
                                <div style="border-top: 1px solid #7f1d1d; margin: 20px 0;"></div>
                                <p
                                    style="margin: 0; color: #d1d5db; font-size: 14px; line-height: 1.5; font-family: Helvetica, Arial, sans-serif;">
                                    Your account has been automatically suspended by the system. To restore access, you
                                    must contact the HR department or your Manager immediately.
                                </p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding-top: 20px;">
                            <a href="mailto:<?= Yii::$app->params['adminEmail'] ?>"
                                style="color: #dc2626; font-family: Helvetica, Arial, sans-serif; text-decoration: underline; font-size: 14px;">
                                Contact Support
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>