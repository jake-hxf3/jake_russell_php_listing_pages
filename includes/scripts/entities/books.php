<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

//  get the mySQLi object for all the books, aka items from the books table on the database
/*  @param string|null $search (optional, passed when searched)
*   @return $mysqli_result
*/
function books_getData(?string $search=null) {
    if ($search) {
        $search = htmlspecialchars($search);
        // use a full text search
        // filter rows with instances of that string in title and author columns
        $result = query('SELECT * FROM books WHERE MATCH(books.title, books.author) AGAINST(?);', [$search]);

        return $result;
    } 
    // if search is not provided or empty, simply return all books
    return query('SELECT * FROM books;');
}


/*  get one book data resulting in an associative array
*   // To be used in the book detail page
*   @param int $id
*   @return $book|null
*/
function books_loadId(int $id) {
    // fail case: invalid (negative) id
    if ($id < 1) {
        return null;
    }

    $queryResult = query('SELECT * FROM books WHERE books.id = ?;', [$id]);

    // fail case: if the id is not found
    if(!$queryResult) {
        return null;
    }

    // fail case: if unable to fetch the book
    $book = mysqli_fetch_assoc($queryResult);
    if(!$book) {
        return null;
    }

    return $book;
}