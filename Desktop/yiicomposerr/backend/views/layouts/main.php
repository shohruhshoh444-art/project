<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;


$newUsers = User::find()
    ->where(['status' => User::STATUS_ACTIVE])
    ->orderBy(['id' => SORT_DESC])
    ->limit(10)
    ->all();

$newUsersCount = count($newUsers);

if (Yii::$app->controller->action->id === 'login') {
    echo $this->render(
        'main-login',
        ['content' => $content]
    );
} else {

    if (class_exists('backend\assets\AppAsset')) {
        backend\assets\AppAsset::register($this);
    } else {
        \app\assets\AppAsset::register($this);
    }

    \dmstr\web\AdminLteAsset::register($this);


    $directoryAsset = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');
?>
    <?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">

    <head>
        <meta charset="<?= Yii::$app->charset ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
        <style>
            .main-header .navbar,
            .main-header .logo {
                background-color: #28a745 !important;
                background: linear-gradient(90deg, #28a745 0%, #1e7e34 100%) !important;
            }
            .main-sidebar {
                background-color: #1a1d20 !important;
            }
            .sidebar-menu>li.active>a,
            .sidebar-menu>li:hover>a {
                border-left-color: #ffc107 !important;
                color: #ffc107 !important;
            }
            .btn-success,
            .btn-primary {
                background-color: #ffc107 !important;
                border-color: #ffc107 !important;
                color: #000 !important;
                font-weight: bold;
                border-radius: 20px;
            }
            .user-panel {
                background: rgba(255, 255, 255, 0.05);
                margin: 10px;
                border-radius: 8px;
            }
        </style>

    </head>

    <body class="hold-transition skin-green sidebar-mini">
        <?php $this->beginBody() ?>
        <div class="wrapper">

            <?= $this->render(
                'header.php',
                ['directoryAsset' => $directoryAsset]
            ) ?>

            <?= $this->render(
                'left.php',
                ['directoryAsset' => $directoryAsset]
            )
            ?>

            <?= $this->render(
                'content.php',
                ['content' => $content, 'directoryAsset' => $directoryAsset]
            ) ?>

        </div>

        <?php $this->endBody() ?>
    </body>

    </html>
    <?php $this->endPage() ?>
<?php } ?>