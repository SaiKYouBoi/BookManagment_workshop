<?php 


class LibraryService
{
    private BookRepository $repo;

     public function __construct(BookRepository $repo)
    {
        $this->repo = $repo;
    }

    public function addBook(
        string $title,
        int $authorId,
        string $authorName,
        string $authorEmail,
        float $price,
        int $stock
    ): void {
        $author = new Author($authorId, $authorName, $authorEmail);
        $book   = new Book(null, $title, $author, $price, $stock);

        $this->repo->save($book);
    }

    public function findBook(string $title): ?array
    {
        return $this->repo->findByTitle($title);
    }

    public function getBooks(): array
    {
        return $this->repo->getBooks();
    }
}