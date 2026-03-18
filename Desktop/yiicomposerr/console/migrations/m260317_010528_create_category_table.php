<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%category}}`.
 */
class m260317_010528_create_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->unique(), 
            'status' => $this->integer()->defaultValue(10), 
        ]);

    
        $categories = [
            ['Web Design'],
            ['Web Development'],
            ['Online Marketing'],
            ['Keyword Research'],
            ['Email Marketing'],
        ];

        foreach ($categories as $category) {
            $this->insert('{{%category}}', [
                'name' => $category[0],
            ]);
        }
    }
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }
}
