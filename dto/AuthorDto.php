<?php

declare(strict_types=1);

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="AuthorDto",
 *     @OA\Property(property="name", type="string", maxLength=255),
 *     @OA\Property(property="birth_year", type="integer"),
 *     @OA\Property(property="country", type="string", maxLength=255)
 * )
 */
class AuthorDto extends Model
{
    public int $id;
    public string $name;
    public int $birthYear;
    public string $country;
    public string $createdAt;
}