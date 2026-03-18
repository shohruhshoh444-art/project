<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "post".
 *
 * @property int $id
 * @property int|null $author_id
 * @property string $title
 * @property string|null $content
 * @property string $created_at
 * @property string|null $short_content
 */
class Post extends \yii\db\ActiveRecord
{

    const STATUS_PENDING = 0;
    const STATUS_ACTIVE = 1;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'post';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'content', 'short_content', 'category_id'], 'default', 'value' => null, ],
            [['author_id'], 'integer'],
            [['title'], 'required'],
            [['content', 'short_content'], 'string'],
            [['category_id', 'status'], 'integer'],
            [['created_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['author_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author_id' => 'Author ID',
            'title' => 'Title',
            'content' => 'Content',
            'short_content' => 'Short Content',
            'category_id' => 'Category',
            'created_at' => 'Created At',
        ];
    }
    public function getAuthor()
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'author_id']);
    }
    public function getComments()
    {
        return $this->hasMany(\common\models\Comment::class, ['post_id' => 'id'])
            ->where(['status' => \common\models\Comment::STATUS_ACTIVE])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getTags()
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])
            ->viaTable('post_tag', ['post_id' => 'id']);
    }
}
