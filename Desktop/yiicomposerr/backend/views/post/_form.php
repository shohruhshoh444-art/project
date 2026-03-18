<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;

/** @var yii\web\View $this */
/** @var common\models\Post $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="post-form box box-primary">
    <?php $form = ActiveForm::begin(); ?>
    <div class="box-body">

        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'short_content')->textarea(['rows' => 3]) ?>
        <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
        <?= $form->field($model, 'category_id')->dropDownList(
            ArrayHelper::map(Category::find()->all(), 'id', 'name'),
            ['prompt' => 'Kategoriyani tanlang...']
        ) ?>
        <?= $form->field($model, 'status')->dropDownList([
            0 => 'Kutilmoqda (Moderatsiya)',
            1 => 'Tasdiqlangan (E\'lon qilish)',
        ]) ?>
    </div>
    <div class="box-footer">
        <?= Html::submitButton('Saqlash', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
