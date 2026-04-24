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
    // UPDATED: Fallbacks for Issue Reporting
    $subject = "Task Issue Reported";
    $brief = "An employee has reported an issue on a task.";
    $content = "An issue has been reported on an in-progress task."; 
}

// 3. COMMON REPLACEMENTS
$content = str_replace('[[sitename]]', Yii::$app->params['siteName'], $content);
$content = str_replace('../../uploads/emails/uploads', $fullurl.'uploads/emails/uploads', $content);

// 4. USER INFO REPLACEMENTS (Recipient = Manager)
if (isset($userinfo)) {
    $content = str_replace('[[name]]', $userinfo->name, $content);
    $content = str_replace('[[lastname]]', $userinfo->lastname, $content);
}
if (isset($user)) {
    $content = str_replace('[[email]]', $user->email, $content);
}

// 5. TASK SPECIFIC DATA PREP
if (isset($task)) {
    // Fetch Employee Name (The person who reported the issue)
    $empInfo = \app\models\UserInfo::findOne(['id' => $task->employee_id]);
    $employeeName = $empInfo ? $empInfo->name . ' ' . $empInfo->lastname : 'Employee';
    
    // UPDATED: Use the $issue variable passed from the Mails model
    $issueDetails = isset($issue) ? $issue : 'See details in dashboard';

    // Replace text placeholders
    $content = str_replace('[[tasktitle]]', $task->title, $content);
    $content = str_replace('[[employeename]]', $employeeName, $content);
    // UPDATED: Match the placeholder we used in the Mails model
    $content = str_replace('[[issuedetails]]', $issueDetails, $content);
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
        <tr>
            <td bgcolor="#ffffff" align="center" style="padding: 15px 15px 70px 15px;" class="section-padding">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 500px;"
                    class="responsive-table">
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">

                                <tr>
                                    <td align="center"
                                        style="font-family: Helvetica, Arial, sans-serif; color: #333333; padding-bottom: 20px;">
                                        <?= $content ?>
                                    </td>
                                </tr>

                                <?php if(isset($task)){ ?>
                                <tr>
                                    <td align="center" style="padding-bottom: 20px;">
                                        <div style="
                                            background-color: #fffbeb; 
                                            border-left: 4px solid #f59e0b; 
                                            border-radius: 4px; 
                                            padding: 20px; 
                                            width: 85%; 
                                            margin: 0 auto; 
                                            text-align: left;
                                            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                                        ">
                                            <p
                                                style="margin: 0 0 10px 0; font-family: Helvetica, Arial, sans-serif; color: #b45309; font-size: 15px;">
                                                <strong>Task:</strong> <span
                                                    style="color:#333;"><?= $task->title ?></span>
                                            </p>

                                            <div style="border-top: 1px solid #fef3c7; margin: 10px 0;"></div>

                                            <p
                                                style="margin: 5px 0; font-family: Helvetica, Arial, sans-serif; color: #555; font-size: 14px;">
                                                <strong>Reported By:</strong>
                                                <?= isset($employeeName) ? $employeeName : 'Employee' ?>
                                            </p>
                                            <p
                                                style="margin: 5px 0; font-family: Helvetica, Arial, sans-serif; color: #555; font-size: 14px;">
                                                <strong>Issue Details:</strong><br>
                                                <span
                                                    style="color: #d97706; font-weight: bold; display: block; margin-top: 5px;">
                                                    <?= isset($issueDetails) ? nl2br(htmlspecialchars($issueDetails)) : 'Not provided' ?>
                                                </span>
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-top: 20px;">
                                        <table border="0" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td align="center" style="border-radius: 5px;" bgcolor="#6c757d">
                                                    <a href="<?= $url ?>task/view?id=<?= $task->id ?>" target="_blank"
                                                        style="font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; text-decoration: none; border-radius: 5px; padding: 12px 25px; border: 1px solid #6c757d; display: inline-block; font-weight:bold;">
                                                        Review Issue &rarr;
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <?php } ?>

                                <?php if(isset($userinfo) && !empty($userinfo->anti_phish_code)){ ?>
                                <tr>
                                    <td align="center"
                                        style="padding-top: 40px; font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #999;">
                                        Anti-Phishing Code: <strong><?= $userinfo->anti_phish_code ?></strong>
                                    </td>
                                </tr>
                                <?php } ?>

                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>