<?php 
function display_books(array $books): void {
    foreach ($books as $book) {
        echo $book->getTitle() . " by " . $book->getAuthor()->getauthorName() .
             " - " . $book->getPrice() . "DH (Stock: " . $book->getStock() . ")\n";
    }
}