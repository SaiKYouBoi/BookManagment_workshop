<?php

require 'src/Core/Database.php';
require 'src/Entities/Author.php';
require 'src/Entities/Book.php';
require 'src/Repositories/BookRepository.php';
require 'src/Services/LibraryService.php';
require 'src/Helpers/displaybook.php';

$library = new LibraryService(new BookRepository());


$library->addBook(
    '7ALWA DELKOK',
    1,                 
    'SAIKOYBOI',        
    'saikyouboi@gmail.com',    
    29.99,
    5
);

print_r($library->findBook('7ALWA DELKOK'));

$books = $library->getBooks();

display_bookss($books);
