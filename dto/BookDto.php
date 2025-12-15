<?php

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="BookDto",
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="title", type="string")
 * )
 */
class BookDto extends Model
{
    public int $id;
    public int $authorId;
    public string $title;
    public int $pages;
    public string $language;
    public string $genre;
    public string $description;
    public string $createdAt;
}