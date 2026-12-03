<?php
require_once __DIR__ . '/includes/scripts/entities/books.php';

// get the search from the URL
$search         = $_GET['search'] ?? null;
// get the book data which is the query result
$bookData       = getBooks($search);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLUTEUS | MORTIS - Specials</title>
</head>
<body>
    <header>
        <h1>The MORTIS Shelf</h1>
    </header>
    <main>
        <search>
            <h2 class="hidden">Search a book by title or author</h2>
            <form action="index.php" method="GET">
                <label for="search">Search:</label>
<!--The method is GET, so that will set the search attribute to the URL and set the $search variable to the input value.-->
                <input type="text" id="search" name="search" placeholder="Book title/author" value="<?php echo $search; ?>">
                <button id="search-btn" type="submit">
                    <span id="search-btn-txt" focusable="false">SEARCH</span>
                    <span id="search-btn-arrows" aria-hidden="true" focusable="false">&gt;&gt;</span>
                </button>
            </form>            
        </search>

        <ul>
            <h2 class="hidden">List of books</h2>
        <!--Loop and do the fetching from the query result until all is loaded. We should get an associative array with string fields-->
        <?php while ($book = mysqli_fetch_array($bookData, MYSQLI_ASSOC)): ?>
            <li>
                <a href="details.php?id=<?php echo $book['id']; ?>">
                    <img src="" alt="">
                    <span class="li-title"><?php echo $book['title']; ?></span>
                    <span class="li-author">by <?php echo $book['author']; ?></span>
                </a>
            </li>
        <?php endwhile; ?>        
        </ul>

    </main>

    <footer>
        <h2 class="hidden">Main Footer</h2>
        <p>© Copyright 2026 Pluteus, Inc.</p>
    </footer>
</body>
</html>