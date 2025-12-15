<?php

use yii\db\Migration;

class m251214_134311_init extends Migration
{
    public function safeUp()
    {
        $this->createTable('authors', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'birth_year' => $this->integer(),
            'country' => $this->string(100),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('books', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'pages' => $this->integer(),
            'language' => $this->string(50),
            'genre' => $this->string(100),
            'description' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_books_author_id',
            'books',
            'author_id',
            'authors',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Тестовые данные
        $this->batchInsert('authors', ['name', 'birth_year', 'country'], [
            ['Лев Толстой', 1828, 'Россия'],
            ['Фёдор Достоевский', 1821, 'Россия'],
            ['Антон Чехов', 1860, 'Россия'],
        ]);

        $this->batchInsert('books',
            ['title', 'author_id', 'pages', 'language', 'genre', 'description'],
            [
                ['Война и мир', 1, 1225, 'русский', 'роман-эпопея', 'Роман-эпопея Льва Толстого'],
                ['Анна Каренина', 1, 864, 'русский', 'роман', 'Роман о трагической любви'],
                ['Преступление и наказание', 2, 672, 'русский', 'роман', 'Психологический роман о студенте Раскольникове'],
                ['Вишнёвый сад', 3, 96, 'русский', 'пьеса', 'Пьеса Антона Чехова'],
            ]
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_books_author_id', 'books');
        $this->dropTable('books');
        $this->dropTable('authors');
    }
}
