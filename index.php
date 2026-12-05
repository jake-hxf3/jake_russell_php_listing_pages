<?php
require_once __DIR__ . '/includes/scripts/entities/books.php';
require_once __DIR__ . '/includes/scripts/entities/images.php';

// get the search from the URL
$search         = $_GET['search'] ?? null;
// get the book data which is the query result
$bookData       = books_getData($search);
// if any of the book data is fetched
$bfetched       = false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/grid.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <title>PLUTEUS | MORTIS - Specials</title>
</head>
<body>
    <header>
        <h1>MORTIS Shelf</h1>
        <div id="main-header" class="grid-con">
            <div class="main-logo col-span-2">
                <img src="images/PLUTEUS.svg" alt="PLUTEUS main logo">
            </div>
            <button id="burger" aria-label="toggle mobile menu" aria-controls="burger-menu" aria-expanded="false" class="col-start-4 col-end-5">≡</button>
                <nav id="burger-menu" class="col-span-full m-col-start-3 m-col-end-12">
                    <h2 class="hidden">Main Navigation</h2>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Explore</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Authors</a></li>
                    </ul>     
                    
                    <div id="login">
                        <a href="#" class="link-reset">LOGIN</a>
                        <a href="#" class="link-reset">
                            <span class="hidden">Check Your Shelf</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" focusable="false" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </a>
                    </div> 
                </nav>         
        </div>

    </header>
    <main>
        <search>
            <h2 class="hidden">Search a book by title or author</h2>
            <form id="booksearch" action="index.php" method="GET">
                <label for="search" class="hidden">Search:</label>
                <!--The method is GET, so that will set the search attribute to the URL and set the $search variable to the input value.-->
                <input type="text" id="search" name="search" placeholder="Book title/author" value="<?php echo $search; ?>">
                <button id="search-btn" class="btn-blue" type="submit">
                    <span class="hidden">Search</span>
                    <span id="search-btn-txt" aria-hidden="true" focusable="false">SEARCH</span>
                    <span id="search-btn-arrows" aria-hidden="true" focusable="false">&gt;&gt;</span>
                </button>
            </form>            
        </search>

        <section>
            <h2 class="hidden">List of books</h2>

            <ul id="booklist" class="grid-con">        
            <!--Loop and do the fetching from the query result until all is loaded. We should get an associative array with string fields-->
            <?php while ($book = mysqli_fetch_assoc($bookData)): ?>
                <li class="col-span-2 m-col-span-3">
                    <a href="details.php?id=<?php echo $book['id']; ?>">
                        <img class="book-cover" 
                            sizes="40vw, (min-width: 768px) 21vw"
                            srcset="<?php 
                                $srcdata = bookCover_getSrcset($book['id']);
                                echo $srcdata['srcset']; 
                            ?>"
                            src="<?php echo $srcdata['src']; ?>" 
                            loading="lazy"
                            alt="Book Cover Thumbnail">
                        <span class="li-title"><?php echo $book['title']; ?></span>
                        <span class="hidden">by</span>
                        <span class="li-author"><?php echo $book['author']; ?></span>
                    </a>
                </li>
            <?php
                $bfetched = true;
                endwhile; 
            ?>        
            </ul>

            <!-- If no book is fetched, show the following -->
            <?php if(!$bfetched):?>
                <p>Sorry, there's currently no such book in our database</p>
            <?php endif ?>

        </section>

    </main>

    <footer class="grid-con">
        <h2 class="hidden">Main Footer</h2>
        <div id="footer-info" class="col-span-full m-col-span-6">
            <div class="main-logo">
                <img src="images/PLUTEUS.svg" alt="PLUTEUS main logo">
            </div>
            <p>© Copyright 2026 Pluteus, Inc.</p>            
        </div>

        
        <nav id="footer-menu" class="col-span-2 m-col-start-9 m-col-end-13">
            <h2 class="hidden">Footer navigation</h2>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Explore</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Authors</a></li>
            </ul>           
        </nav>
    </footer>

    <script type="text/javascript" src="main.js"></script>
</body>
</html>