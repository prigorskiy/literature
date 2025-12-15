<?php

declare(strict_types=1);

namespace app\controllers;

use app\dto\AuthorCreateDto;
use app\dto\AuthorUpdateDto;
use app\exceptions\ConflictException;
use app\exceptions\NotFoundException;
use app\exceptions\ValidationException;
use app\services\AuthorService;
use Exception;
use OpenApi\Annotations as OA;
use Yii;
use yii\rest\Controller;

/**
 * @OA\Tag(
 *     name="authors",
 *     description="методы для работы с авторами"
 * )
 */
class AuthorController extends Controller
{
    private AuthorService $authorService;

    public function __construct($id, $module, AuthorService $authorService, $config = [])
    {
        $this->authorService = $authorService;
        parent::__construct($id, $module, $config);
    }

    /**
     * @OA\Get(
     *     path="/authors",
     *     tags={"authors"},
     *     summary="Выбрать список авторов",
     *     description="Выбрать список авторов",
     *     @OA\Response(
     *         response=200,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorListDto")
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Ошибка на сервере"
     *     )
     * )
     */
    public function actionIndex(): array
    {
        try {
            return $this->authorService->findAll();
        } catch (Exception $e) {
            Yii::$app->response->setStatusCode(500);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * @OA\Post(
     *     path="/authors",
     *     tags={"authors"},
     *     summary="Создать автора",
     *     description="Создать автора",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Данные об авторе",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorCreateDto")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorDto")
     *     ),
     *     @OA\Response(
     *          response="422",
     *          description="Ошибка валидации",
     *     ),
     *      @OA\Response(
     *          response="500",
     *          description="Ошибка на сервере"
     *      )
     * )
     */
    public function actionCreate(): array
    {
        try {
            $dto = new AuthorCreateDto($this->request->getBodyParams());
            $result = $this->authorService->create($dto);
            Yii::$app->response->setStatusCode(201);

            return $result;
        } catch (ValidationException $e) {
            Yii::$app->response->setStatusCode(422);
            return [
                'success' => false,
                'errors' => $e->getErrors(),
            ];
        } catch (Exception $e) {
            Yii::$app->response->setStatusCode(500);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * @OA\Put(
     *     path="/authors/{id}",
     *     tags={"authors"},
     *     summary="Обновить автора",
     *     description="Обновить автора по id",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         description="Данные для обновления автора",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorUpdateDto")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorDto")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Сущность не найдена"
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Ошибка валидации",
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Ошибка на сервере"
     *     )
     * )
     */
    public function actionUpdate($id): array
    {
        try {
            $dto = new AuthorUpdateDto();
            $dto->load(Yii::$app->request->post(), '');

            return $this->authorService->update((int)$id, $dto);
        } catch (NotFoundException $e) {
            Yii::$app->response->setStatusCode(404);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        } catch (ValidationException $e) {
            Yii::$app->response->setStatusCode(422);
            return [
                'success' => false,
                'errors' => $e->getErrors(),
            ];
        } catch (Exception $e) {
            Yii::$app->response->setStatusCode(500);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * @OA\Delete(
     *     path="/authors/{id}",
     *     tags={"authors"},
     *     summary="Удалить автора",
     *     description="Удалить автора по id",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/AuthorDto")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Сущность не найдена"
     *     ),
     *     @OA\Response(
     *         response="409",
     *         description="Конфликт при обращении",
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Ошибка на сервере"
     *     )
     * )
     */
    public function actionDelete($id): array
    {
        try {
            return $this->authorService->delete((int)$id);
        } catch (NotFoundException $e) {
            Yii::$app->response->setStatusCode(404);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        } catch (ConflictException $e) {
            Yii::$app->response->setStatusCode(409);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        } catch (Exception $e) {
            Yii::$app->response->setStatusCode(500);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
