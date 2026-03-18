<?php

use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;

/* @var $this \yii\web\View */
/* @var $content string */
?>

<header class="main-header">

    <?= Html::a('<span class="logo-mini">APP</span><span class="logo-lg">' . Yii::$app->name . '</span>', Yii::$app->homeUrl, ['class' => 'logo']) ?>

    <nav class="navbar navbar-static-top" role="navigation">
        <a href="<?= Yii::$app->homeUrl ?>" class="logo">
            <span class="logo-mini"><b>K</b>.</span>
            <span class="logo-lg"><b>Klean</b><span style="color: #ffc107;">Admin</span></span>
        </a>


        <div class="navbar-custom-menu">

            <ul class="nav navbar-nav">

                <?php
                $newComments = \common\models\Comment::find()
                    ->with('user')
                    ->orderBy(['id' => SORT_DESC])
                    ->limit(20)
                    ->all();
                $commentsCount = count($newComments);
                ?>


                <!-- 2. HTML qismi -->
                <li class="dropdown messages-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-envelope-o"></i>
                        <span class="label label-success"><?= $commentsCount ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="header">Sizda <?= $commentsCount ?> ta yangi izoh bor</li>
                        <li>
                            <ul class="menu">
                                <?php if ($commentsCount > 0): ?>
                                    <?php foreach ($newComments as $comment): ?>
                                        <li>
                                            <a href="<?= \yii\helpers\Url::to(['comment/view', 'id' => $comment->id]) ?>">
                                                <div class="pull-left">
                                                    <img src="<?= $directoryAsset ?>/img/user2-160x160.jpg" class="img-circle" alt="User Image" />
                                                </div>
                                                <h4>
                                                    <?= isset($comment->user) ? \yii\helpers\Html::encode($comment->user->username) : 'Mehmon' ?>
                                                    <small><i class="fa fa-clock-o"></i> <?= date('H:i', $comment->created_at) ?></small>
                                                </h4>
                                                <?= \yii\helpers\Html::encode(\yii\helpers\StringHelper::truncate($comment->text, 40)) ?>
                                                </p>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="header text-center">Yangi izohlar mavjud emas</li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <li class="footer">
                            <a href="<?= \yii\helpers\Url::to(['comment/index']) ?>">Barcha izohlarni ko'rish</a>
                        </li>
                    </ul>
                </li>

                <?php
                $newUsers = \common\models\User::find()
                    ->where(['status' => \common\models\User::STATUS_ACTIVE])
                    ->orderBy(['id' => SORT_DESC])
                    ->limit(10)
                    ->all();
                $newUsersCount = count($newUsers);
                ?>

                <li class="dropdown notifications-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-bell-o"></i>
                        <span class="label label-warning"><?= $newUsersCount ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="header">Sizda <?= $newUsersCount ?> ta yangi foydalanuvchi bor</li>
                        <li>
                            <ul class="menu">
                                <?php if ($newUsersCount > 0): ?>
                                    <?php foreach ($newUsers as $user): ?>
                                        <li>
                                            <a href="<?= \yii\helpers\Url::to(['user/view', 'id' => $user->id]) ?>">
                                                <i class="fa fa-user text-aqua"></i>
                                                <?= \yii\helpers\Html::encode($user->username) ?> ro'yxatdan o'tdi
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li><a href="#">Yangi foydalanuvchilar yo'q</a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <li class="footer">
                            <a href="<?= \yii\helpers\Url::to(['user/index']) ?>">Barchasini ko'rish</a>
                        </li>
                    </ul>
                </li>



                <!-- user -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?= $directoryAsset ?>/img/user2-160x160.jpg" class="user-image" alt="User Image" />
                        <span class="hidden-xs">
                            <p><?= Yii::$app->user->identity->username ?></p>
                        </span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img src="<?= $directoryAsset ?>/img/user2-160x160.jpg" class="img-circle"
                                alt="User Image" />

                            <p>
                            <p><?= Yii::$app->user->identity->username ?></p>
                            - Web Developer
                            <small>Member since Nov. 2012</small>
                            </p>
                        </li>

                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="#" class="btn btn-default btn-flat">Profile</a>
                            </div>
                            <div class="pull-right">
                                <?= Html::a(
                                    'Sign out',
                                    ['/site/logout'],
                                    ['data-method' => 'post', 'class' => 'btn btn-default btn-flat']
                                ) ?>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>