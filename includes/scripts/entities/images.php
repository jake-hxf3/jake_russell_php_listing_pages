<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

/*  validate and standardize book cover url
*   //in the database the URL column is given as either a file name (implied within the images folder) or an actual web url
*   @param int $id
*   @return string $string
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

/*  get all resolutions for the book cover url and return an array of strings
//  the first is for the srcset, the second is the src fallback filename
*   @param int $id
*   @return array $srcdata|null
*/
function bookCover_getSrcset(int $id) {
    $data = bookCover_getData($id);
    if(!$data) {
        return null;
    }

    $srcdata = [
        'srcset' => '',
        'src' => '',
    ];

    while($images = mysqli_fetch_assoc($data)) {
        $filename = $images['source'] ?? '';
        $filename = bookCover_stdLink($filename);
        $res = $images['resolution'] ?? '';

        if(!$srcdata['src']) {
            $srcdata['src'] = $filename;
        }

        // format: images/name.jpg 300w,
        $srcdata['srcset'] .= $filename." ".$res."w, ";
    }

    return $srcdata;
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



/*  upload a book cover to the database, replacing the old image with the same source
*   @param int $book_id
*   @param string $filename
*/
function bookCover_upload(int $book_id, string $filename) {
    if($book_id < 0 || !$filename) {
        return;
    }

    $file = $filename;

    if(!filter_var($filename, FILTER_VALIDATE_URL)) {
        // look in the images folder if the url isn't correct
        
        $file = "images/".$filename;
        
        if(!is_file($file)) {
            return;
        }
    }

    $res = (int)(getimagesize($file)[0] ?? 0);
    var_dump($res);

    query("DELETE FROM `images` WHERE `images`.`source` = ?",[$filename]);

    $query = "INSERT INTO `images`(`book_id`, `source`, `resolution`) VALUES (?, ?, ?)";
    $bindings = [$book_id, $filename, $res];

    return (bool)query($query, $bindings);
}


/* the following function collects the image files in the images folder that starts with the bookId
*   it may replace the entire old image entries with that bookId
/* by default the images have this naming convention:
*   bookId_cscale,w_resolution.jpg
*   @param int $book_id
*   @param string $filename
*/
function bookCover_uploadAllByBookId(int $book_id, bool $replace = false) {
    if($book_id < 0) {
        return false;
    }

    if($replace) {
        query("DELETE FROM `images` WHERE `images`.`book_id` = ?", [$book_id]);
    }

    foreach (glob("images/".$book_id."*.{jpg,png,gif,webp}", GLOB_BRACE) as $path) {
        $file = basename($path);
        //var_dump($file);

        $res = (int)(getimagesize($path)[0] ?? 0);

        query("DELETE FROM `images` WHERE `images`.`source` = ?", [$file]);

        $query = "INSERT INTO `images`(`book_id`, `source`, `resolution`) VALUES (?, ?, ?)";
        $bindings = [$book_id, $file, $res];

        query($query, $bindings);
    }
}


/* the following function collects the image files in the images folder, extract data from the file names and add into the database
*  however it will also delete the existing images
*/
function bookCover_uploadEntireFolder() {
    query("DELETE FROM `images`", []);
    
    foreach (glob("images/*.{jpg,png,gif,webp}", GLOB_BRACE) as $path) {
        $file = basename($path);
        $filename = pathinfo($path, PATHINFO_FILENAME);

        // upload to $book_id = 1 by default
        $book_id = (int)$filename ?: 1;
        $res = (int)(getimagesize($path)[0] ?? 0);

        $query = "INSERT INTO `images`(`book_id`, `source`, `resolution`) VALUES (?, ?, ?)";
        $bindings = [$book_id, $file, $res];

        query($query, $bindings);
    }
}