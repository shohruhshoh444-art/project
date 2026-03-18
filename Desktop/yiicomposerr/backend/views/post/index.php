<?php

use common\models\Post;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\PostSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Postlar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="post-index box box-primary">
    <div class="box-header with-border">
        <h1><?= Html::encode($this->title) ?></h1>
        <p>
            <?= Html::a('Yangi Post yaratish', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    </div>

    <div class="box-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                'title',
                [
                    'attribute' => 'category_id',
                    'label' => 'Kategoriya',
                    'value' => function($model) {
                        return $model->category ? $model->category->name : 'Kategoriya yo\'q';
                    },
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function($model) {
                        return $model->status == 1 
                            ? '<span class="label label-success">Tasdiqlangan</span>' 
                            : '<span class="label label-warning">Kutilmoqda</span>';
                    },
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete} {approve}',
                    'buttons' => [
                        'approve' => function ($url, $model, $key) {
                            if ($model->status == 0) { 
                                return Html::a('<span class="glyphicon glyphicon-ok"></span>', ['approve', 'id' => $model->id], [
                                    'title' => 'Tasdiqlash',
                                    'class' => 'btn btn-xs btn-default',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Haqiqatan ham ushbu maqolani tasdiqlamoqchimisiz?',
                                ]);
                            }
                            return '';
                        },
                    ],
                ],
            ],
        ]); ?>
    </div>
</div>
