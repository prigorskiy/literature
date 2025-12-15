<?php

namespace app\services;

use app\dto\AuthorUpdateDto;
use app\dto\AuthorCreateDto;
use app\exceptions\ConflictException;
use app\exceptions\NotFoundException;
use app\exceptions\ValidationException;
use app\models\Author;
use app\repositories\AuthorRepository;
use yii\db\Exception;

class AuthorService
{
    private AuthorRepository $authorRepository;

    public function __construct(AuthorRepository $authorRepository)
    {
        $this->authorRepository = $authorRepository;
    }

    /**
     * @return array
     */
    public function findAll(): array
    {
        $dataProvider = $this->authorRepository->search();

        $authors = [];

        foreach ($dataProvider->getModels() as $author) {
            $authors[] = $this->serializeAuthor($author);
        }

        return [
            'success' => true,
            'data' => $authors,
        ];
    }

    /**
     * @param int $id
     * @return array
     * @throws NotFoundException
     */
    public function findOne(int $id): array
    {
        $author = $this->authorRepository->findByIdWithBooks($id);

        if (!$author) {
            throw new NotFoundException('Автор с id ' . $id . ' не найден');
        }

        return [
            'success' => true,
            'data' => $this->serializeAuthor($author),
        ];
    }

    /**
     * @param AuthorCreateDto $dto
     * @return array
     * @throws ValidationException
     * @throws Exception
     */
    public function create(AuthorCreateDto $dto): array
    {
        if (!$dto->validate()) {
            throw new ValidationException($dto);
        }

        $author = new Author();
        $author->load($dto->attributes, '');

        if (!$this->authorRepository->save($author)) {
            throw new ValidationException($author);
        }

        return [
            'success' => true,
            'data' => $this->serializeAuthor($author),
        ];
    }

    /**
     * @param int $id
     * @param AuthorUpdateDto $dto
     * @return array
     * @throws Exception
     * @throws NotFoundException
     * @throws ValidationException
     */
    public function update(int $id, AuthorUpdateDto $dto): array
    {
        // выборка автора по id
        $author = $this->authorRepository->findById($id);

        if (!$author) {
            throw new NotFoundException('Автор с id ' . $id . ' не найден');
        }

        // проверка входных данных
        if (!$dto->validate()) {
            throw new ValidationException($dto);
        }

        $author->load($dto->attributes, '');

        // сохранение новых данных
        if (!$this->authorRepository->save($author)) {
            throw new ValidationException($author);
        }

        return [
            'success' => true,
            'data' => $this->serializeAuthor($author),
        ];
    }

    /**
     * @param int $id
     * @return array
     * @throws ConflictException
     * @throws NotFoundException
     */
    public function delete(int $id): array
    {
        // выборка автора по id
        $author = $this->authorRepository->findById($id);

        if (!$author) {
            throw new NotFoundException('Автор с id ' . $id . ' не найден');
        }

        // подсчёт количества книг у автора
        $bookCount = $this->authorRepository->countBooks($author);

        if ($bookCount > 0) {
            throw new ConflictException('У автора есть ' . $bookCount . ' книг. Сначала удалите книи.');
        }

        // попытка удаления автора
        if (!$this->authorRepository->delete($author)) {
            throw new \RuntimeException('Не удалось удалить автора');
        }

        return [
            'success' => true,
        ];
    }

    /**
     * @param Author $author
     * @return array
     */
    private function serializeAuthor(Author $author): array
    {
        return [
            'name' => $author->name,
            'birth_year' => $author->birth_year,
            'country' => $author->country,
        ];
    }
}
