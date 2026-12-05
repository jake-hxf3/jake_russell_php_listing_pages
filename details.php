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

$srcdata = bookCover_getSrcset($id);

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
        <h1 class="hidden">Book Cover</h1>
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
        <div id="book-intro" class="grid-con">
            <img 
                sizes="80vw, (min-width: 768px) 30vw"
                srcset="<?php echo $srcdata['srcset'] ?>"
                src="<?php echo $srcdata['src'] ?>" 
                alt="Book Cover" class="book-cover col-span-full m-col-start-1 m-col-end-6">
                
            <div id="book-intro-text" class="col-span-full m-col-start-7 m-col-end-13">
                <section>
                    <h2 class="book-title"><?php echo $book['title']; ?></h2>
                    <p class="book-author">
                        <span class="hidden">by</span>
                        <?php echo $book['author']; ?>
                    </p>                    
                </section>

                <section>
                    <h3 class="hidden">Short description</h3>
                    <ul class="book-genre">
                        <p class="hidden">Genres</p>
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

                    <p class="book-desc"><?php echo $book['desc']?></p>
                </section>

                <div class="book-btns">
                    <button class="btn-blue btn-action">Add to My Shelf</button>
                    <button class="btn-orange btn-action">See on Amazon</button>
                </div>
            </div>            
        </div>

        <div class="grid-con">
            <div id="book-about" class="col-span-full m-col-start-5 m-col-end-13">
                <section id="book-about-intro">
                    <h2 class="book-about">About</h2>
                    <div class="book-about-link-con">
                        <a href="index.php" class="link-back link-reset">Back to List</a>                    
                    </div>
                </section>
                <p class="book-synop"><?php echo $book['synopsis']?></p>
            </div>
        </div>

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