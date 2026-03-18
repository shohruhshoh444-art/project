<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView; 

/** @var yii\web\View $this */
/** @var common\models\Post $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Posts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="post-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'short_content:ntext',
            'content:ntext',
            'category_id',
            'status',
            'author_id',
        ],
    ]) ?>

    <hr>
    <h3>Ushbu maqolaga yozilgan izohlar</h3>

    <?= GridView::widget([
        'dataProvider' => new \yii\data\ActiveDataProvider([
            'query' => $model->getComments(), 
        ]),
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'text:ntext',
            'status',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'comment',
                'template' => '{view} {approve} {delete}',
                'buttons' => [
                    'approve' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-ok"></span>', ['comment/approve', 'id' => $model->id], [
                            'title' => 'Tasdiqlash',
                            'data-method' => 'post',
                            'class' => 'btn btn-xs btn-success'
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
