<?php

declare(strict_types=1);

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="BookUpdateDto",
 *     @OA\Property(property="title", type="string", maxLength=255),
 *     @OA\Property(property="author_id", type="integer"),
 *     @OA\Property(property="pages", type="integer", minimum=1),
 *     @OA\Property(property="language", type="string", maxLength=255),
 *     @OA\Property(property="genre", type="string", maxLength=255),
 *     @OA\Property(property="description", type="string")
 * )
 */
class BookUpdateDto extends Model
{
    public string $title;
    public int $author_id;
    public int $pages;
    public string $language;
    public string $genre;
    public string $description;

    public function rules()
    {
        return [
            [['title', 'language', 'genre'], 'string', 'max' => 255],
            [['author_id', 'pages'], 'integer', 'min' => 1],
            [['description'], 'string'],
        ];
    }
}