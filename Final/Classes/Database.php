<?php
class Database{

    public static function connectDB()
    {
        global $con;
        date_default_timezone_set('Asia/Manila');
        try {
            $db_host = 'localhost';
            $db_name = 'job_tracker';
            $db_user = 'root';
            $user_pw = '';

            $con = new PDO('mysql:host='.$db_host.'; dbname='.$db_name, $db_user, $user_pw);
            $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $con->exec("SET CHARACTER SET utf8");
            return $con; // Return the connection object
        }
        catch (PDOException $err) {
            echo "<center><h3>You are currently denied access to the Database. Contact the Web Administrator</h3></center>";
            file_put_contents('PDOErrors.txt', $err, FILE_APPEND);
            die();
        }
    }
}
?>
