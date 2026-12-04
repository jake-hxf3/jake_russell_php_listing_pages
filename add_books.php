<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cover Images</title>
</head>
<body>
    <h1>Upload cover image files</h1>
    <form action="includes/scripts/process_add_books.php" action="POST">
        <label for="upload">Choose a profile picture:</label>
        <input type="file" id="upload" name="upload[]" multiple accept="image/png, image/jpeg" />
        <label for="issue_id">Set book Id</label>
        <input type="number" id="book_id" name="book_id">
        <button type="submit">Submit</button>
    </form>
</body>
</html>