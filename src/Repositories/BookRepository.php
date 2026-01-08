<?php


class BookRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function save($book)
    {

        $stmt = $this->db->prepare(
            "INSERT INTO books (title,author_id,price,stock)
                VALUES (:title,:author_id,:price,:stock)"
        );

        $stmt->execute([
            ':title' => $book->getTitle(),
            ':author_id' => $book->getAuthor()->getauthorID(),
            ':price' => $book->getPrice(),
            ':stock' => $book->getStock()
        ]);
    }

    public function findbyTitle($title)
    {

        $stmt = $this->db->prepare(
            "SELECT * FROM books WHERE title = :title"
        );

        $stmt->execute([':title' => $title]);

        return $stmt->fetch() ?: null;
    }

    public function Books()
    {

        $stmt = $this->db->prepare("
            SELECT * FROM books");

        $stmt->execute();

        return $stmt->fetchAll();

    }

    public function getBooks(): array
    {
        $stmt = $this->db->prepare("
        SELECT 
            b.id,
            b.title,
            b.price,
            b.stock,
            a.id   AS author_id,
            a.name AS author_name,
            a.email AS author_email
        FROM books b
        JOIN authors a ON a.id = b.author_id
    ");

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $books = [];

        foreach ($rows as $row) {
            $author = new Author(
                $row['author_id'],
                $row['author_name'],
                $row['author_email']
            );

            $books[] = new Book(
                $row['id'],
                $row['title'],
                $author,
                $row['price'],
                $row['stock']
            );
        }

        return $books;
    }


}

