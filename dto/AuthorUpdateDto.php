<?php

declare(strict_types=1);

namespace app\dto;

use OpenApi\Annotations as OA;
use yii\base\Model;

/**
 * @OA\Schema(
 *     schema="AuthorUpdateDto",
 *     required={"name", "birth_year", "country"},
 *     @OA\Property(property="name", type="string", maxLength=255),
 *     @OA\Property(property="birth_year", type="integer", minimum=1000),
 *     @OA\Property(property="country", type="string", maxLength=255)
 * )
 */
class AuthorUpdateDto extends Model
{
    public string $name;
    public int $birthYear;
    public string $country;

    public function rules(): array
    {
        return [
            [['name', 'birth_date', 'country'], 'required'],
            [['name', 'country'], 'string', 'max' => 255],
            [['birth_year'], 'integer', 'min' => 1000, 'max' => (int)date('Y')],
        ];
    }
}