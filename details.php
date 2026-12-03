<?php
require_once __DIR__ . '/includes/scripts/entities/books.php';
require_once __DIR__ . '/includes/scripts/helpers.php';

// false case: the field in the URL is not ?id=
// false case: the id is not an int
$id     = array_key_exists('id', $_GET) ? intval($_GET['id']) : null;

// false case: if the id is not provided (returns null)
$book  = ($id !== null) ? getBookById($id) : null;

// false case: if the book with the id is not found
if (!$book) {
    throwEntityNotFoundError("Book");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--To be replaced -->
    <title>Book Detail</title>
</head>
<body>
    <header>
        <h1><?php echo $book['title']; ?> - Book Details</h1>
    </header>
    <main>
        <div>
            <img src="" alt="Book Cover">
            <section>
                <h2 class="book-title"><?php echo $book['title']; ?></h2>
                <p class="book-author">
                    <span class="hidden">by</span>
                    <?php echo $book['author']; ?>
                </p>
                <p class="book-genre">Genres</p>
                <p class="book-desc">Short Description</p>
                <button>Add to My Shelf</button>
                <button>See on Amazon</button>
            </section>            
        </div>

        <section>
            <h2>About</h2>
            <a href="index.html">Back to List</a>
            <p class="book-synop"></p>
        </section>

    </main>

    <footer>
        <h2 class="hidden">Main Footer</h2>
        <p>© Copyright 2026 Pluteus, Inc.</p>
    </footer>
</body>
</html>