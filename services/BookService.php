<?php

namespace app\services;

use app\exceptions\NotFoundException;
use app\exceptions\ValidationException;
use app\models\Book;
use app\repositories\AuthorRepository;
use app\repositories\BookRepository;
use app\dto\BookCreateDto;
use app\dto\BookFilterDto;
use app\dto\BookUpdateDto;
use yii\db\Exception;

class BookService
{
    private BookRepository $bookRepository;
    private AuthorRepository $authorRepository;

    public function __construct()
    {
        $this->bookRepository = new BookRepository();
        $this->authorRepository = new AuthorRepository();
    }

    /**
     * @param BookFilterDto $filter
     * @return array
     */
    public function findAll(BookFilterDto $filter): array
    {
        $dataProvider = $this->bookRepository->search($filter);

        $books = [];
        foreach ($dataProvider->getModels() as $book) {
            $books[] = $this->serializeBook($book);
        }

        return [
            'success' => true,
            'data' => $books,
        ];
    }

    /**
     * @param int $id
     * @return array
     * @throws NotFoundException
     */
    public function findOne(int $id): array
    {
        $book = $this->bookRepository->findByIdWithAuthor($id);

        if (!$book) {
            throw new NotFoundException('Книга с id ' . $id . ' не найдена');
        }

        return [
            'success' => true,
            'data' => $this->serializeBook($book),
        ];
    }

    /**
     * @param BookCreateDto $dto
     * @return array
     * @throws NotFoundException
     * @throws ValidationException
     * @throws Exception
     */
    public function create(BookCreateDto $dto): array
    {
        if (!$dto->validate()) {
            throw new ValidationException($dto);
        }

        // проверка существование автора
        $author = $this->authorRepository->findById($dto->author_id);
        if (!$author) {
            throw new NotFoundException('Автор с id ' . $dto->author_id . ' не найден');
        }

        $book = new Book();
        $book->load($dto->attributes, '');

        if (!$this->bookRepository->save($book)) {
            throw new ValidationException($book);
        }

        return [
            'success' => true,
            'data' => $this->serializeBook($book),
        ];
    }

    /**
     * @param int $id
     * @param BookUpdateDto $dto
     * @return array
     * @throws Exception
     * @throws NotFoundException
     * @throws ValidationException
     */
    public function update(int $id, BookUpdateDto $dto): array
    {
        $book = $this->bookRepository->findById($id);

        if (!$book) {
            throw new NotFoundException('Книга с id ' . $id . ' не найдена');
        }

        if (!$dto->validate()) {
            throw new ValidationException($dto);
        }

        // Если меняется автор, проверяем его существование
        if ($dto->author_id && $dto->author_id != $book->author_id) {
            $author = $this->authorRepository->findById($dto->author_id);
            if (!$author) {
                throw new NotFoundException('Автор с id ' . $dto->author_id . ' не найден');
            }
        }

        $book->load($dto->attributes, '');

        if (!$this->bookRepository->save($book)) {
            throw new ValidationException($book);
        }

        return [
            'success' => true,
            'data' => $this->serializeBook($book),
        ];
    }

    /**
     * @param int $id
     * @return array
     * @throws NotFoundException
     */
    public function delete(int $id): array
    {
        $book = $this->bookRepository->findById($id);

        if (!$book) {
            throw new NotFoundException('Книга с id ' . $id . ' не найдена');
        }

        if (!$this->bookRepository->delete($book)) {
            throw new \RuntimeException('Не удалось удалить книгу');
        }

        return [
            'success' => true
        ];
    }

    /**
     * @param Book $book
     * @return array
     */
    private function serializeBook(Book $book): array
    {
        return [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author ? $book->author->name : null,
            'pages' => $book->pages,
            'language' => $book->language,
            'genre' => $book->genre,
            'description' => $book->description,
            'created_at' => $book->created_at ? date('Y-m-d H:i:s', strtotime($book->created_at)) : null,
        ];
    }
}
