<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Author extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'author';
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name', 'country'], 'string', 'max' => 255],
            [['birth_year'], 'integer'],
        ];
    }

    public function fields(): array
    {
        // Поля, которые всегда возвращаются
        return [
            'name',
            'birth_year',
            'country',
        ];
    }

    public function extraFields(): array
    {
        return [
            'id',
        ];
    }

    public function getBooks(): ActiveQuery
    {
        return $this->hasMany(Book::class, ['author_id' => 'id']);
    }
}
