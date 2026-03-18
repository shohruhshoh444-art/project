<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm; 

$this->title = 'Kirish';
$this->context->layout = 'main-login'; 
?>

<p class="login-box-msg text-center" style="margin-bottom: 20px;">Enter your login and password to log in.</p>

<?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Login', 'class' => 'form-control'])->label(false) ?>

    <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Parol', 'class' => 'form-control'])->label(false) ?>

    <div class="row" style="margin-top: 20px;">
        <div class="col-xs-8 col-sm-8">
            <?= $form->field($model, 'rememberMe')->checkbox() ?>
        </div>
        <div class="col-xs-4 col-sm-4 text-right">
            <?= Html::submitButton('Kirish', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
        </div>
    </div>

<?php ActiveForm::end(); ?>
