<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create User', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'id',
        'username',
        'email:email',
        [
            'attribute' => 'status',
            'format' => 'raw',
            'value' => function($model) {
                if ($model->status == 10) {
                    return '<span class="label label-success">Faol</span>';
                }
                return '<span class="label label-danger">Bloklangan</span>';
            },
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{view} {update} {status}',
            'buttons' => [
                'status' => function ($url, $model) {
                    $icon = ($model->status == 10) ? 'ban-circle' : 'ok-circle';
                    $title = ($model->status == 10) ? 'Bloklash' : 'Faollashtirish';
                    $class = ($model->status == 10) ? 'btn-danger' : 'btn-success';

                    return Html::a('<span class="glyphicon glyphicon-'.$icon.'"></span>', ['toggle-status', 'id' => $model->id], [
                        'title' => $title,
                        'class' => 'btn btn-xs '.$class,
                        'data-method' => 'post',
                        'data-confirm' => "Foydalanuvchi holatini o'zgartirmoqchimisiz?",
                    ]);
                },
            ],
        ],
    ],
]); ?>


</div>
