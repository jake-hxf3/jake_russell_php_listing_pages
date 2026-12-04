<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

/*  validate and standardize book cover url
*   //in the database the URL column is given as either a file name (implied within the images folder) or an actual web url
*   @param int $id
*   @return $max|null
*/
function bookCover_stdLink(string $string) {
    // if it's a web URL return immediately
    if (filter_var($string, FILTER_VALIDATE_URL)) {
        return $string;
    }

    // if it's a path, check if the file exists
    if (file_exists($string)) {
        return $string;
    }

    // if it's not, it's implied it's a file in the images folder

    if(!str_starts_with($string, 'images/')) {
        $string = 'images/'.$string;
    }
    return $string;
}

/*  get the mySQLi object for images based on the book id
*   @param int $id
*   @return $queryResult|null
*/
function bookCover_getData(int $id) {
    // fail case: invalid (negative) id and resolution
    if ($id < 1) {
        return null;
    }

    $query = "SELECT * FROM images WHERE images.book_id = ?";

    $queryResult = query($query, [$id]);

    if(!$queryResult) {
        return null;
    }
    return $queryResult;
}

/*  get maximum resolution book cover url
*   @param int $id
*   @return $max|null
*/
function bookCover_getMaxRes(int $id) {
    $data = bookCover_getData($id);
    if(!$data) {
        return null;
    }

    $maxRes = 0;
    $max = null;

    while($images = mysqli_fetch_assoc($data)) {
        $res = $images['resolution'] ?? 0;
        
        if($maxRes < $res) {
            $maxRes = $res;
            $max = $images['source'] ?? null;
        }
    }

    $max_url = bookCover_stdLink($max ?? '');

    return $max_url;
}