<?php
use yii\helpers\Html;
use backend\assets\AppAsset;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title>Klean Admin | Login</title>
    <?php $this->head() ?>
    <style>
        body.login-page {
            background: #28a745; 
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        .login-box {
            width: 400px; background: #fff; padding: 40px; border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-top: 8px solid #ffc107; 
        }
        .login-logo { font-size: 40px; text-align: center; margin-bottom: 20px; }
        .login-logo b { color: #28a745; } 
        .login-logo span { color: #ffc107; } 
        
        .btn-primary { 
            background-color: #ffc107; 
            border: none; color: #000; font-weight: 700; width: 100%;
            padding: 12px; border-radius: 30px; transition: 0.3s;
        }
        .btn-primary:hover { background-color: #e0a800; color: #000; transform: translateY(-2px); }
        
        .form-control { 
            border-radius: 5px; height: 45px; border: 1px solid #ddd;
            padding-left: 15px;
        }
        .form-control:focus { border-color: #28a745; box-shadow: none; }
        .login-box-msg { color: #666; font-size: 15px; margin-bottom: 25px; text-align: center; }
    </style>
</head>
<body class="login-page">
<?php $this->beginBody() ?>
    <div class="login-box">
        <div class="login-logo">
            <a href="#" style="text-decoration: none;"><b>Klean</b><span>Admin</span></a>
        </div>
        <p class="login-box-msg">Administrator control panel</p>
        <?= $content ?>
    </div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
