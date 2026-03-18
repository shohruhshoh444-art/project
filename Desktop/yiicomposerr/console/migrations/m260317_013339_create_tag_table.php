<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tag}}`.
 */
class m260317_013339_create_tag_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tag}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->unique(),
        ]);
        $tags = ['Design', 'Development', 'Marketing', 'SEO', 'Writing', 'Consulting'];

        foreach ($tags as $tag) {
            $this->insert('{{%tag}}', [
                'name' => $tag,
            ]);
        }
    }

    public function safeDown()
    {
        $this->dropTable('{{%tag}}');
    }
}
