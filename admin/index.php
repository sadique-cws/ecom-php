<?php include_once("../comman/dbConnect.php");?>
<?php include_once("../comman/config.php");
session_start();

if(!isset($_SESSION['email'])){
    redirect("login.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<?php include_once "comman/adminheader.php";?>
    
    <div class="flex px-[10%] mt-5 gap-10">
        <div class="w-3/12"><?php include_once "comman/sidebar.php";?></div>
        <div class="w-9/12">
            <div class="grid grid-cols-2 gap-10">
                <div class="bg-rose-600 text-white px-3 py-2 rounded shadow">
                    <h1 class="text-5xl font-semibold"><?php echo count_data($connect, 'category');?></h1>
                    <h2 class="text-3xl">Total Categories</h2>
                </div>
                 <div class="bg-teal-600 text-white px-3 py-2 rounded shadow">
                    <h1 class="text-5xl font-semibold"><?php echo count_data($connect, 'products');?></h1>
                    <h2 class="text-3xl">Total Products</h2>
                </div>
            </div>
        </div>
    </div>
    


</body>
</html>