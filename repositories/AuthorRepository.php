<?php

declare(strict_types=1);

namespace app\repositories;

use app\models\Author;
use yii\data\ActiveDataProvider;
use yii\db\Exception;

class AuthorRepository
{
    /**
     * @param int $id
     * @return Author|null
     */
    public function findById(int $id): ?Author
    {
        return Author::findOne($id);
    }

    /**
     * @param int $id
     * @return Author|null
     */
    public function findByIdWithBooks(int $id): ?Author
    {
        return Author::find()
            ->with('books')
            ->where(['id' => $id])
            ->one();
    }

    /**
     * @return ActiveDataProvider
     */
    public function search(): ActiveDataProvider
    {
        $query = Author::find()->with('books');

        return new ActiveDataProvider([
            'query' => $query,
        ]);
    }

    /**
     * @param Author $author
     * @return bool
     * @throws Exception
     */
    public function save(Author $author): bool
    {
        return $author->save();
    }

    /**
     * @return bool
     */
    public function delete(Author $author): bool
    {
        return $author->delete() !== false;
    }

    /**
     * @param Author $author
     * @return int
     */
    public function countBooks(Author $author): int
    {
        return $author->getBooks()->count();
    }
}