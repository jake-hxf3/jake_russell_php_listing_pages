<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

//  get all the books, aka items from the books table on the database
/*  @param string|null $search (optional, passed when searched)
*   @return $mysqli_result
*/
function getBooks(?string $search=null) {
    if ($search) {
        $search = htmlspecialchars($search);
        return query('SELECT * FROM books WHERE title LIKE ?;', ['%'.$search.'%']);
    } 
    return query('SELECT * FROM books;');
}