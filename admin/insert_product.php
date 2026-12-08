<?php include_once("../comman/dbConnect.php");?>
<?php include_once("../comman/config.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class="flex flex-1 items-center justify-between bg-black text-white px-[10%] py-5">
        <a href="" class="text-2xl font-semibold">Ecom - Admin Panel</a>
    </div>
    
    <div class="flex px-[10%] mt-5 gap-10">
        <div class="w-3/12"><?php include_once "comman/sidebar.php";?></div>
        <div class="w-9/12">
                <div class="flex flex-1 gap-10">
                   
                        <div class="bg-sky-200 p-3 rounded shadow w-full">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="mb-3 flex flex-col">
                                    <label for="">Title</label>
                                    <input type="text" placeholder="e.g product title" name="title" class="w-full border px-3 py-2 rounded">
                                </div>
                                 <div class="mb-3 flex flex-col">
                                    <label for="">brand</label>
                                    <input type="text" placeholder="e.g tata" name="brand" class="w-full border px-3 py-2 rounded">
                                </div>
                                 <div class="mb-3 flex flex-col">
                                    <label for="">category</label>
                                    <select name="category_id" class="w-full border px-3 py-2 rounded">
                                        <option value="">select category</option>
                                        <?php 
                                        $categories = calling_data($connect, "category");
                                        foreach($categories as $cat){
                                        ?>
                                        <option value="<?php echo $cat['id'];?>"><?php echo $cat['cat_title'];?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="mb-3 flex flex-col">
                                    <label for="">price</label>
                                    <input type="number" placeholder="e.g tata" name="price" class="w-full border px-3 py-2 rounded">
                                </div>
                                <div class="mb-3 flex flex-col">
                                    <label for="">discount price</label>
                                    <input type="number" placeholder="e.g tata" name="discount_price" class="w-full border px-3 py-2 rounded">
                                </div>
                                <div class="mb-3 flex flex-col">
                                    <label for="">product image</label>
                                    <input type="file" placeholder="e.g tata" name="image" class="w-full border px-3 py-2 rounded">
                                </div>
                                 <div class="mb-3 flex flex-col">
                                    <label for="">product description</label>
                                    <textarea placeholder="e.g write about product" name="description" class="w-full border px-3 py-2 rounded"></textarea>
                                </div>
                                <div class="mb-3">
                                    <input type="submit" name="create" value="Create" class="bg-black text-white px-3 py-2 w-full rounded">
                                </div>
                            </form>
                            <?php
                                if(isset($_POST['create'])){

                                    $image = $_FILES['image']['name'];
                                    $tmp_image = $_FILES['image']['tmp_name'];
                                    move_uploaded_file($tmp_image, "../images/product_images/$image");

                                    $data = [
                                        'title' => $_POST['title'],
                                        'brand' => $_POST['brand'],
                                        'price' => $_POST['price'],
                                        'discount_price' => $_POST['discount_price'],
                                        'category_id' => $_POST['category_id'],
                                        'description' => $_POST['description'],
                                        'image' => $image
                                    ];

                                    if(insert_data($connect, "products", $data)){
                                        redirect("manage_products.php");
                                    }
                                    else{
                                        msg("creating products failed");
                                    }

                                }
                            ?>
                        </div>
                </div>
        </div>

    </div>
    


</body>
</html>