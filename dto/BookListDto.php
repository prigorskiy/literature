<?php

declare(strict_types=1);

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="BookListDto",
 *     @OA\Property(property="id", type="string", maxLength=255),
 *     @OA\Property(property="title", type="string", maxLength=255),
 *     @OA\Property(property="author", type="string"),
 *     @OA\Property(property="pages", type="integer", minimum=1),
 *     @OA\Property(property="language", type="string", maxLength=255),
 *     @OA\Property(property="genre", type="string", maxLength=255),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="created_at", type="string")
 * )
 */
class BookListDto extends Model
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