    <?php 
    

    // redirect function 
    function redirect($page){
        echo "<script>window.open('$page','_self')</script>";
    }
    // message function
    function msg($msg){
        echo "<script>alert('$msg')</script>";
    }

    function insert_data($connect, $table, $data){
        /* $data = [
                'name' => 'sadique',
                'roll' => 22
        ]
        */
        // insert into $table (col1, col2) value ('value1','value2');
        $cols = implode(",", array_keys($data));
        $values = implode("','", array_values($data));


        $query = "insert into $table ($cols) value ('$values')";
        $run = mysqli_query($connect, $query);
        return $run;

        
    }

    function calling_data($connect,$table){
        $query = mysqli_query($connect, "select * from $table");
        $data = [];
        while($row = mysqli_fetch_array($query)){
            $data[] = $row;
        }
        return $data;
    }

     function count_data($connect,$table){
        $query = mysqli_query($connect, "select * from $table");
        $count = mysqli_num_rows($query);
        return $count;
    }



    ?>
