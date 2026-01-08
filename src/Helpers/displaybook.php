<?php

function display_bookss(array $books): void {
    foreach ($books as $book) {
        echo $book->getTitle() . " | ";
        echo $book->getPrice() . "DH | ";
        echo "Stock: " . $book->getStock() . "\n";
    }
}
