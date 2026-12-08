<?php 
    include_once("comman/dbConnect.php");
?>
<?php 
    include_once("comman/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php include_once("comman/header.php");?>
    
    <div class="flex w-full px-[10%] py-5">
        <div class="w-3/12">
            <div class="flex flex-col">
                <?php 
                $category= calling_data($connect, "category");
                foreach($category as $cat){
                ?>
                <a href="" class="bg-slate-100 px-3 py-2 rounded hover:bg-sky-100 w-full"><?php echo $cat['cat_title'];?></a>
                <?php } ?>
            </div>
        </div>
         <div class="w-9/12">
            <div class="grid grid-cols-4 gap-10 px-10">
                <?php 
                $callingProducts = calling_data($connect, "products JOIN category on products.category_id = category.id");
                foreach($callingProducts as $pro){
                ?>
                    <div class="bg-slate-100 border border-slate-300 rounded-lg relative">
                        <span class='absolute text-xs right-2 top-2 px-2 py-1 text-white rounded-full bg-sky-400/100'><?php echo $pro['cat_title'];?></span>
                        <img src="images/product_images/<?php echo $pro['image'];?>" class="w-full" alt="">
                        <div class="p-3">
                            <h2 class="text-lg font-semibold"><?php echo $pro['title'];?></h2>
                            <h3>₹<?php echo $pro['discount_price'];?> <del class='text-slate-400'>₹<?php echo $pro['price'];?></del></h3>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    
</body>
</html>