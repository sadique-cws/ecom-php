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
                    <div class="w-9/12">
                        <table class="w-full border">
                            <thead>
                                <tr>
                                    <th class="border p-3">id</th>
                                    <th class="border p-3">title</th>
                                    <th class="border p-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $data = calling_data($connect, "category");

                                foreach($data as $d){
                                ?>
                                <tr>
                                    <td class="border p-3"><?php echo $d['id'];?></td>
                                    <td class="border p-3"><?php echo $d['cat_title'];?></td>
                                    <td class="border p-3">
                                        <a href="" class="bg-red-500 text-white px-3 py-2 text-xs">X</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="w-3/12">
                        <div class="bg-sky-200 p-3 rounded shadow">
                            <form action="" method="post">
                                <div class="mb-3 flex flex-col">
                                    <label for="">Category Title</label>
                                    <input type="text" placeholder="e.g Fashion" name="title" class="w-full border px-3 py-2 rounded">
                                </div>
                                <div class="mb-3">
                                    <input type="submit" name="create" value="Create" class="bg-black text-white px-3 py-2 w-full rounded">
                                </div>
                            </form>
                            <?php
                                if(isset($_POST['create'])){
                                    $data = [
                                        'cat_title' => $_POST['title']
                                    ];

                                    if(insert_data($connect, "category", $data)){
                                        redirect("manage_category.php");
                                    }
                                    else{
                                        msg("creating category failed");
                                    }

                                }
                            ?>
                        </div>
                    </div>
                </div>
        </div>

    </div>
    


</body>
</html>