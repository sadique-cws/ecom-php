<?php include_once("../comman/dbConnect.php");?>
<?php include_once("../comman/config.php");

session_start(); // this for enable $_SESSION 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php include_once "comman/adminheader.php";?>

    
    <div class="flex px-[10%] justify-center mt-5 gap-10">
        <div class="w-4/12">
            <div class="bg-slate-100">
                <h2 class="text-3xl font-semibold p-2">Login for Admin</h2>
                <div class="p-4">
                    <form action="" method="post">
                        <div class="mb-3 flex flex-col">
                            <label for="">Email</label>
                            <input type="text" placeholder="enter. email" name="email" class="w-full px-3 py-2 rounded">
                        </div>
                         <div class="mb-3 flex flex-col">
                            <label for="">password</label>
                            <input type="password" placeholder="e.g *******" name="password" class="w-full px-3 py-2 rounded">
                        </div>
                         <div class="mb-3 flex flex-col">
                            <input type="submit" value="Login" name="login" class="w-full px-3 py-2 bg-black text-white rounded">
                        </div>
                    </form>
                    <?php 
                    if(isset($_POST['login'])){
                        $email = $_POST['email'];
                        $password = md5($_POST['password']);

                        $query = mysqli_query($connect, "select * from admin where email='$email' AND password='$password'");
                        $count = mysqli_num_rows($query);

                        if($count > 0){
                            $_SESSION['email'] = $email;
                            redirect("index.php");
                        }
                        else{
                            msg("email or password is incorrect");
                        }
                    }

                    ?>
                </div>
            </div>
        </div>
    </div>
    


</body>
</html>