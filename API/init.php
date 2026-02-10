    <?php
    $server_name = 'localhost';
    $username = 'root';
    $password = '';
    $db_name = 'fanclub';
    $conn = new mysqli($server_name,$username,$password,$db_name);
    
    if ($conn->connect_error) 
        {
            die(json_encode([
                'success' => false, 
                'message' => 'Database connection failed'
            ]));
        }
        // else
        // {
        //     echo "DB connection sucessfully";
        // }

    ?>