<?php

declare(strict_types=1);

namespace app\controllers;

use app\exceptions\NotFoundException;
use app\exceptions\ValidationException;
use app\services\BookService;
use app\dto\BookCreateDto;
use app\dto\BookFilterDto;
use app\dto\BookUpdateDto;
use Exception;
use OpenApi\Annotations as OA;
use Yii;
use yii\rest\Controller;

/**
 * @OA\Tag(
 *     name="books",
 *     description="методы для работы с книгами"
 * )
 */
class BookController extends Controller
{
    private BookService $bookService;

    public function __construct($id, $module, BookService $authorService, $config = [])
    {
        $this->bookService = $authorService;
        parent::__construct($id, $module, $config);
    }

    /**
     * @OA\Get(
     *     path="/books",
     *     tags={"books"},
     *     summary="Выбрать список книг",
     *     description="Выбрать список книг с возможностью фильтрации",
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(
     *         name="author[]",
     *         in="query",
     *         description="Фильтр по именам (допустим множественный выбор)",
     *         @OA\Schema(
     *             type="array",
     *             @OA\Items(type="string"),
     *             example={"Лев Толстой", "Федор Достоевский"}
     *         ),
     *         style="form",
     *         explode=false
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/BookListDto")
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Ошибка на сервере"
     *     )
     * )
     */
    public function actionIndex(): array
    {
        $filter = new BookFilterDto();
        $filter->load(Yii::$app->request->get(), '');

        if (!$filter->validate()) {
            Yii::$app->response->setStatusCode(400);
            return [
                'success' => false,
                'errors' => $filter->errors,
            ];
        }

        try {
            return $this->bookService->findAll($filter);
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
     *     path="/books",
     *     tags={"books"},
     *     summary="Создать книгу",
     *     description="Создать книгу",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Данные книги",
     *         @OA\JsonContent(ref="#/components/schemas/BookCreateDto")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/BookDto")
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
    public function actionCreate(): array
    {
        try {
            $dto = new BookCreateDto();
            $dto->load(Yii::$app->request->post(), '');

            $result = $this->bookService->create($dto);
            Yii::$app->response->setStatusCode(201);
            return $result;
        } catch (ValidationException $e) {
            Yii::$app->response->setStatusCode(422);
            return [
                'success' => false,
                'errors' => $e->getErrors(),
            ];
        } catch (NotFoundException $e) {
            Yii::$app->response->setStatusCode(404);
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

    /**
     * @OA\Put(
     *     path="/books/{id}",
     *     tags={"books"},
     *     summary="Обновить книгу",
     *     description="Обновить книгу по id",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         description="Данные о книге",
     *         @OA\JsonContent(ref="#/components/schemas/BookUpdateDto")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/BookDto")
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
            $dto = new BookUpdateDto();
            $dto->load(Yii::$app->request->post(), '');

            return $this->bookService->update((int)$id, $dto);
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
     *     path="/books/{id}",
     *     tags={"books"},
     *     summary="Удалить книгу",
     *     description="Удалить книгу по id",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Успешное выполнение",
     *         @OA\JsonContent(ref="#/components/schemas/BookDto")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Сущность не найдена"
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
            return $this->bookService->delete((int)$id);
        } catch (NotFoundException $e) {
            Yii::$app->response->setStatusCode(404);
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
