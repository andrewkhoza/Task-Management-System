<?php
// Get current user identity to check role
$identity = Yii::$app->user->identity;
$role = $identity ? $identity->role : null;
$userId = Yii::$app->user->id;
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <?php if ($role == 10) { // Super Admin ?>
                <li class="menu-title">System Administration</li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/admin/dashboard">
                        <i data-feather="server"></i>
                        <span>Super Admin Dash</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span>Manage All Users</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/admin/admin-index">Super Admins</a></li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/admin/manager-index">Managers</a></li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/admin/hr-index">HR</a></li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/admin/user-index">User/Employees</a></li>
                    </ul>
                </li>
                <!-- <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/admin/sys-settings">
                        <i data-feather="settings"></i>
                        <span>Global Settings</span>
                    </a>
                </li> -->
                <?php } ?>

                <?php if ($role == 10 || $role == 20) { // Admin or Manager ?>
                <li class="menu-title">Task Management</li>

                <?php if ($role == 20) { ?>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/managers/dashboard">
                        <i data-feather="grid"></i>
                        <span>Manager Dashboard</span>
                    </a>
                </li>
                <?php } ?>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="inbox"></i>
                        <span>My Tasks</span>
                    </a>
                    <ul class="sub-menu">
                        <?php $taskUrl = ($role == 10) ? '/task/admin-tasks' : '/task/manager-tasks'; ?>
                        <li><a href="<?= \Yii::$app->request->baseurl . $taskUrl ?>">Active Tasks</a></li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/history">Performance History</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="check-square"></i>
                        <span>Team Monitoring</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/manager-index">Team Tasks</a></li>
                        <li>
                            <a href="<?= \Yii::$app->request->baseurl ?>/task/reviews">
                                <span>Verify Completion</span>
                                <?php 
                                        $reviewCount = \app\models\Task::find()
                                            ->where(['manager_id' => $userId, 'status' => 'submitted_for_review'])
                                            ->count();
                                        if ($reviewCount > 0) { 
                                    ?>
                                <span class="badge rounded-pill bg-warning float-end"><?= $reviewCount ?></span>
                                <?php } ?>
                            </a>
                        </li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/verified">Verified Tasks</a></li>
                    </ul>
                </li>
                <?php } ?>

                <?php if ($role == 10 || $role == 30) { // Admin or HR ?>
                <li class="menu-title">HR & Oversight</li>
                <?php if ($role == 30) { ?>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/hr/dashboard">
                        <i data-feather="pie-chart"></i>
                        <span>HR Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="inbox"></i>
                        <span>My Tasks</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/hr-tasks">Active Tasks</a></li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/history">Performance History</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="check-square"></i>
                        <span>Team Monitoring</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/hr-index">Team Tasks</a></li>
                        <li>
                            <a href="<?= \Yii::$app->request->baseurl ?>/task/reviews">
                                <span>Verify Completion</span>
                                <?php 
                                        $reviewCount = \app\models\Task::find()
                                            ->where(['manager_id' => $userId, 'status' => 'submitted_for_review'])
                                            ->count();
                                        if ($reviewCount > 0) { 
                                    ?>
                                <span class="badge rounded-pill bg-warning float-end"><?= $reviewCount ?></span>
                                <?php } ?>
                            </a>
                        </li>
                        <li><a href="<?= \Yii::$app->request->baseurl ?>/task/verified">Verified Tasks</a></li>
                    </ul>
                </li>
                <?php } ?>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/task/missed-deadlines">
                        <i data-feather="alert-triangle"></i>
                        <span>Missed Deadlines</span>
                    </a>
                </li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/user/blocked">
                        <i data-feather="lock"></i>
                        <span>Blocked List</span>
                    </a>
                </li>
                <?php } ?>

                <?php if ($role == 40) { // Employee ?>
                <li class="menu-title">My Work</li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/site/dashboard">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/task/user-index">
                        <i data-feather="inbox"></i>
                        <span>My Active Tasks</span>
                        <?php 
                                $pendingCount = \app\models\Task::find()
                                    ->where(['employee_id' => $userId, 'status' => 'Pending'])
                                    ->count();
                                if ($pendingCount > 0) { 
                            ?>
                        <span class="badge rounded-pill bg-danger float-end"><?= $pendingCount ?></span>
                        <?php } ?>
                    </a>
                </li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/task/history">
                        <i data-feather="check-circle"></i>
                        <span>Performance History</span>
                    </a>
                </li>
                <?php } ?>

                <li class="menu-title">Account</li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/user/profile">
                        <i data-feather="user"></i>
                        <span>My Profile</span>
                    </a>
                </li>
                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/user/change-password/<?= $userId ?>">
                        <i data-feather="key"></i>
                        <span>Reset Password</span>
                    </a>
                </li>
                <li class="menu-title">Manual</li>
                <li class="nav-item">
                    <a href="<?= yii\helpers\Url::to(['/help/manual']) ?>" class="nav-link">
                        <i data-feather="help-circle" class="nav-icon"></i>
                        <span class="hide-menu">User Manual</span>
                    </a>
                </li>
                <li class="menu-title">Logout</li>

                <li>
                    <a href="<?= \Yii::$app->request->baseurl ?>/site/logout" data-method="post">
                        <i data-feather="log-out"></i>
                        <span>Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>