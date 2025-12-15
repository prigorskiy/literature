<?php

declare(strict_types=1);

namespace app\dto;

use yii\base\Model;

class BookFilterDto extends Model
{
    public string $q;
    public int $author_id;
    public string $genre;
    public string $language;
    public $sort = 'title';
    public $order = 'asc';
    public $per_page = 20;
    public $page = 1;

    public function rules()
    {
        return [
            [['q', 'genre', 'language'], 'string'],
            [['author_id', 'per_page', 'page'], 'integer'],
            [['sort'], 'in', 'range' => ['title', 'pages', 'created_at', 'id']],
            [['order'], 'in', 'range' => ['asc', 'desc']],
            [['per_page'], 'integer', 'min' => 1, 'max' => 100],
            [['page'], 'integer', 'min' => 1],
        ];
    }
}