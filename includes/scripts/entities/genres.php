<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

/*  get the mySQLi object for genres based on the book id
*   // To be used in the book detail page
*   @param int $id
*   @return $queryResult|null
*/
function books_getGenreData(int $id) {
    // fail case: invalid (negative) id
    if ($id < 1) {
        return null;
    }

    // join the relational books_genres table with the genres table
    // the join consists of the ids from both table and the name of the genres
    // filter the rows where the book_id matches the book id variable
    $query = "SELECT `genres`.`name` FROM `genres`
            INNER JOIN `books_genres` ON `genres`.`id` = `books_genres`.`genre_id`
            WHERE `books_genres`.`book_id` = ?";

    $queryResult = query($query, [$id]);

    // fail case: if the id is not found
    if(!$queryResult) {
        return null;
    }

    //$genres = mysqli_fetch_all($queryResult, MYSQLI_ASSOC);
    //$genres = array_column($genres, 'name');

    return $queryResult;
}