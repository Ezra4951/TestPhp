<!DOCTYPE html>
<html>
    <head>
        <meta
        charset= "UTF-8">
        <title> PHP Tutorial </title>
    </head>
 <body>
    <h1> Hello World </h1>
    <hr>
    <form action="Main.php" method="post">
        Namse:
        <br>
        <input type="text" name="user">
        <br>
        Programming Language: 
        <br><input type="text" name="language">
        <input type="submit">
    </form>
    <?php
    echo "<hr>";
    echo "<p>" . $_POST["user"] . " Doesn't like " . $_POST["language"] . ".</p>";
    echo "<p>PHP Version: " . phpversion() . "</p>";
?>
        <hr>
    <a href="https://www.w3schools.com">Visit w3schools to learn PHP</a>
    
 </body>
</html>