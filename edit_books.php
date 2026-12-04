<?php
require_once __DIR__ . '/includes/scripts/helpers.php';
require_once __DIR__ . '/includes/scripts/entities/books.php';

$id     = array_key_exists('id', $_GET) ? intval($_GET['id']) : null;
$book  = ($id !== null) ? books_loadId($id) : null;

if (!$book) {
    throwEntityNotFoundError();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="main.css">
        <title>Edit Book Data</title>
    </head>
    <body>
        <header>
            <h1>Edit: <?php echo $book['name']; ?></h1>
        </header>
        <main>
            <form action="includes/scripts/process_edit_books.php?id=<?php echo $book['id']; ?>" method="POST">
                <div>
                    <label for="title">Book Title:</label>
                    <input id="title" type="text" name="title" value="<?php echo $book['title']; ?>">
                </div>

                <div>
                    <label for="author">Author:</label>
                    <input id="author" type="text" name="author" value="<?php echo $book['author']; ?>">
                </div>

                <div>
                    <label for="desc">Short Description:</label>
                    <input id="desc" type="text" name="author" value="<?php echo $book['author']; ?>">
                </div>

                <div>
                    <button type="submit">Save</button>
                </div>
            </form>
        </main>
        <script src="main.js"></script>
    </body>
</html>
