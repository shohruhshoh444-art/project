<?php

use common\models\Comment;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CommentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Comments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Comment', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php 
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',

            [
                'attribute' => 'post_id',
                'value' => function ($model) {
                    return $model->post ? $model->post->title : 'Noma\'lum';
                },
            ],
            'text:ntext',

            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->status == 1
                        ? '<span class="label label-success">Tasdiqlangan</span>'
                        : '<span class="label label-warning">Kutilmoqda</span>';
                },
            ],
            'created_at:datetime',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {delete} {approve}',
                'buttons' => [
                    'approve' => function ($url, $model, $key) {
                        if ($model->status == 0) {
                            return Html::a('<span class="glyphicon glyphicon-ok"></span>', ['approve', 'id' => $model->id], [
                                'title' => 'Tasdiqlash',
                                'class' => 'btn btn-xs btn-default',
                                'data-method' => 'post',
                                'data-confirm' => 'Ushbu izohni saytda ko\'rsatishga ruxsat berasizmi?',
                            ]);
                        }
                        return ''; 
                    },
                ],
            ],
        ],
    ]); ?>



</div>