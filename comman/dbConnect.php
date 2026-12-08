    <?php 
    define("HOST","localhost");
    define("USER","root");
    define("PASS", "Shaan@123");
    define("DB","ecom");

    $connect = mysqli_connect(HOST, USER, PASS, DB) or die("db connection failed");

    ?>
