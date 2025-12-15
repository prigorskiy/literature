<?php

declare(strict_types=1);

namespace app\repositories;

use app\models\Book;
use app\dto\BookFilterDto;
use yii\data\ActiveDataProvider;
use yii\db\Exception;

class BookRepository
{
    /**
     * @param int $id
     * @return Book|null
     */
    public function findById(int $id): ?Book
    {
        return Book::findOne($id);
    }

    /**
     * @param int $id
     * @return Book|null
     */
    public function findByIdWithAuthor(int $id): ?Book
    {
        return Book::find()
            ->with('author')
            ->where(['id' => $id])
            ->one();
    }

    /**
     * @param BookFilterDto $filter
     * @return ActiveDataProvider
     */
    public function search(BookFilterDto $filter): ActiveDataProvider
    {
        $query = Book::find()->with('author');

        if ($filter->q) {
            $query->andWhere(['or',
                ['ilike', 'title', $filter->q],
                ['ilike', 'description', $filter->q],
                ['ilike', 'genre', $filter->q]
            ]);
        }

        if ($filter->author_id) {
            $query->andWhere(['author_id' => $filter->author_id]);
        }

        if ($filter->genre) {
            $query->andWhere(['ilike', 'genre', $filter->genre]);
        }

        if ($filter->language) {
            $query->andWhere(['ilike', 'language', $filter->language]);
        }

        if (in_array($filter->sort, ['title', 'pages', 'created_at', 'id'])) {
            $sortOrder = strtolower($filter->order) === 'desc' ? SORT_DESC : SORT_ASC;
            $query->orderBy([$filter->sort => $sortOrder]);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $filter->per_page,
                'pageSizeLimit' => [1, 100],
            ],
        ]);
    }

    /**
     * @param Book $book
     * @return bool
     * @throws Exception
     */
    public function save(Book $book): bool
    {
        return $book->save();
    }

    /**
     * @return bool
     */
    public function delete(Book $book): bool
    {
        return $book->delete() !== false;
    }
}