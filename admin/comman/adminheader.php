<div class="flex flex-1 items-center justify-between bg-black text-white px-[10%] py-5">
        <a href="index.php" class="text-2xl font-semibold">Ecom - Admin Panel</a>

        <?php 
        if(isset($_SESSION['email'])){
        ?>
        <a href="logout.php" class="bg-red-600 text-white px-3 py-2">Logout</a>
        <?php } ?>
    </div>