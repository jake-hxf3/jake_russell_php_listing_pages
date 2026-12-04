<?php
require_once __DIR__ . '/includes/scripts/entities/books.php';
require_once __DIR__ . '/includes/scripts/entities/images.php';
require_once __DIR__ . '/includes/scripts/entities/genres.php';
require_once __DIR__ . '/includes/scripts/helpers.php';

// false case: the field in the URL is not ?id=
// false case: the id is not an int
$id     = array_key_exists('id', $_GET) ? intval($_GET['id']) : null;

// false case: if the id is not provided (returns null)
$book  = ($id !== null) ? books_loadId($id) : null;

// false case: if the book with the id is not found
if (!$book) {
    throwEntityNotFoundError("Book");
    exit;
}

//$cover_url = '';

$cover_url = bookCover_getMaxRes($id);

$genres  = books_getGenreData($id);
// if the any of genres is fetched
$gfetched = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <title>PLUTEUS | <?php echo $book['title']; ?> by <?php echo $book['author']; ?></title>
</head>
<body>
    <header>
        <h1>Book Details</h1>
    </header>
    <main>
        <div>
            <img src="<?php echo $cover_url ?>" alt="Book Cover">
            <section>
                <h2 class="book-title"><?php echo $book['title']; ?></h2>
                <p class="book-author">
                    <span class="hidden">by</span>
                    <?php echo $book['author']; ?>
                </p>
                <ul class="book-genre">
                    <h3>Genres</h3>
                    <!--Print out each genre while looping and fetching from the mySQLi object.-->
                    <?php while ($genre = mysqli_fetch_assoc($genres)):?>
                        <li><?php echo $genre['name']; ?></li>
                    <?php 
                        $gfetched = true;
                        endwhile;
                    ?>  
                    <!-- If none is fetched (the variable is unset) then show the following -->
                    <?php if(!$gfetched):?>
                        <li>Unknown</li>
                    <?php endif ?>
                </ul>
                <h3 class="hidden">Short description</h3>
                <p class="book-desc">Short Description</p>
                <button>Add to My Shelf</button>
                <button>See on Amazon</button>
            </section>            
        </div>

        <section>
            <h2>About</h2>
            <a href="index.php">Back to List</a>
            <p class="book-synop"></p>
        </section>

    </main>

    <footer>
        <h2 class="hidden">Main Footer</h2>
        <p>© Copyright 2026 Pluteus, Inc.</p>
    </footer>
</body>
</html>