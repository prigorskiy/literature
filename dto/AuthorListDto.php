<?php

declare(strict_types=1);

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="AuthorListDto",
 *     type="object",
 *     required={"success", "data"},
 *     @OA\Property(
 *         property="data",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/AuthorDto"),
 *         example={
 *             {"name": "Лев Толстой", "birth_year": 1828, "country": "Россия"},
 *             {"name": "Федор Достоевский", "birth_year": 1821, "country": "Россия"},
 *             {"name": "Антон Чехов", "birth_year": 1860, "country": "Россия"}
 *         }
 *     )
 * )
 */
class AuthorListDto extends Model
{
    public AuthorDto $items;
}