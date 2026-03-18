<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%post_tag}}`.
 */
class m260317_015441_create_post_tag_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('post_tag', [
            'post_id' => $this->integer()->notNull(),
            'tag_id' => $this->integer()->notNull(),
        ]);

        $this->addPrimaryKey('pk-post_tag', 'post_tag', ['post_id', 'tag_id']);
        $this->addForeignKey('fk-post_tag-post', 'post_tag', 'post_id', 'post', 'id', 'CASCADE');
        $this->addForeignKey('fk-post_tag-tag', 'post_tag', 'tag_id', 'tag', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-post_tag-post', 'post_tag');
        $this->dropForeignKey('fk-post_tag-tag', 'post_tag');
        $this->dropTable('post_tag');
    }
}
