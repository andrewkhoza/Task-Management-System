<!DOCTYPE html>
<?php
// 1. SETUP VARIABLES
$url = Yii::$app->params['mainUrl'];
$fullurl = Yii::$app->params['mainUrlFull'];

// 2. DETERMINE CONTENT SOURCE
if (isset($emailtxt)) {
    $subject = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_subject);
    $brief = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_brief);
    $content = $emailtxt->text;
} else {
    $subject = "Urgent: Account Strike";
    $brief = "You have missed a deadline.";
    $content = "You have received a strike on your account."; 
}

// 3. COMMON REPLACEMENTS
$content = str_replace('[[sitename]]', Yii::$app->params['siteName'], $content);
$content = str_replace('../../uploads/emails/uploads', $fullurl.'uploads/emails/uploads', $content);

// 4. USER INFO REPLACEMENTS
if (isset($userinfo)) {
    $content = str_replace('[[name]]', $userinfo->name, $content);
    $content = str_replace('[[lastname]]', $userinfo->lastname, $content);
}
if (isset($user)) {
    $content = str_replace('[[email]]', $user->email, $content);
}

// 5. TASK SPECIFIC DATA PREP
if (isset($task)) {
    $content = str_replace('[[tasktitle]]', $task->title, $content);
    $content = str_replace('[[priority]]', ucfirst($task->priority), $content);
    $content = str_replace('[[duedate]]', Yii::$app->formatter->asDate($task->due_date, 'php:d M Y'), $content);
    
    // Get Manager Name (Optional, but available if needed)
    $managerInfo = \console\models\Employee::findOne(['user_id' => $task->manager_id]);
    $managerName = $managerInfo ? $managerInfo->name . ' ' . $managerInfo->lastname : 'Manager';
    $content = str_replace('[[managername]]', $managerName, $content);
}
?>
<html>

<head>
    <title><?= $subject ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <style type="text/css">
    /* CLIENT-SPECIFIC STYLES */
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
        -ms-interpolation-mode: bicubic;
        border: 0;
        height: auto;
        line-height: 100%;
        outline: none;
        text-decoration: none;
    }

    table {
        border-collapse: collapse !important;
    }

    body {
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    /* MOBILE STYLES */
    @media screen and (max-width: 525px) {
        .wrapper {
            width: 100% !important;
            max-width: 100% !important;
        }

        .logo img {
            margin: 0 auto !important;
        }

        .mobile-hide {
            display: none !important;
        }

        .img-max {
            max-width: 100% !important;
            width: 100% !important;
            height: auto !important;
        }

        .responsive-table {
            width: 100% !important;
        }

        .padding {
            padding: 10px 5% 15px 5% !important;
        }

        .section-padding {
            padding: 50px 15px 50px 15px !important;
        }

        .mobile-button-container {
            margin: 0 auto;
            width: 100% !important;
        }

        .mobile-button {
            padding: 15px !important;
            border: 0 !important;
            font-size: 16px !important;
            display: block !important;
        }
    }

    div[style*="margin: 16px 0;"] {
        margin: 0 !important;
    }
    </style>
</head>

<body style="margin: 0 !important; padding: 0 !important;">

    <div
        style="display: none; font-size: 1px; color: #fefefe; line-height: 1px; font-family: Helvetica, Arial, sans-serif; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        <?= $brief ?>
    </div>

    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td bgcolor="#FFFFFF" align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 500px;"
                    class="wrapper">
                    <tr>
                        <td align="center" valign="top" style="padding: 15px 0;" class="logo">
                            <a href="<?= $fullurl ?>" target="_blank">
                                <img alt="Logo" src="<?= $fullurl ?>images/logo_email.png" width="150"
                                    style="display: block; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-size: 16px;"
                                    border="0">
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>