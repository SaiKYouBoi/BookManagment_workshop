    <?php 


    class BookRepository
    {
        private PDO $db;

        public function __construct()
        {
            $this->db = Database::getInstance()->getConnection();
        }

        public function save($book){

            $stmt = $this->db->prepare(
                "INSERT INTO books (title,author_id,price,stock)
                VALUES (:title,:author_id,:price,:stock)"
            );

            $stmt->execute([
                ':title'  => $book->getTitle(),
                ':author_id' => $book->getAuthor()->getauthorID(),
                ':price'  => $book->getPrice(),
                ':stock'  => $book->getStock()
            ]);
        }

        public function findbyTitle($title){

            $stmt = $this->db->prepare(
                "SELECT * FROM books WHERE title = :title"
            );

            $stmt->execute([':title'=>$title]);

            return $stmt->fetch() ?: null;
        }
        
        public function Books(){

            $stmt = $this->db->prepare("
            SELECT * FROM books");


        }
    }

