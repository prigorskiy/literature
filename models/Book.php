<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Book extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'book';
    }

    public function rules(): array
    {
        return [
            [['title', 'author_id'], 'required'],
            [['author_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['title', 'description'], 'filter', 'filter' => 'strip_tags'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public function fields(): array
    {
        return [
            'title',
            'author' => function($model) {
                return $model->author ? $model->author->name : null;
            },
            'pages',
            'language',
            'genre',
        ];
    }

    public function extraFields()
    {
        return [
            'id',
        ];
    }

    /*
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Автоматическое заполнение дат
            if ($this->isNewRecord) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            $this->updated_at = date('Y-m-d H:i:s');
            return true;
        }
        return false;
    }
    */

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}
