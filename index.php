<?php
// session_start();
// session_unset();
// session_destroy();
// die;
class Session{
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function set(string $key,$value){
        self::start();
        $_SESSION[$key]=$value;
    }
    public static function get($key,$default=null){
    self::start();
        echo isset($_SESSION[$key])?$_SESSION[$key]:$default;
    }

    public static function flash($key){
        self::start();
        if(isset($_SESSION[$key])){
            echo $_SESSION[$key];
            unset($_SESSION[$key]);
        }
    }
    public static function remove($key){
        self::start();
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
        }
    }
    public static function destroy() {
        self::start();
        session_unset(); 
        session_destroy(); 
    }

    public static function getAll(){
        self::start();
        print_r( $_SESSION) ;
    }
    
    public static function has($key){
        self::start();
        if(isset($_SESSION[$key])){
            return true;
        }else{
            return false;
        }
    }
}
Session::start();
if($_SERVER['REQUEST_METHOD']=="post"){
    if(isset($_POST['name'])){
        $userName=htmlspecialchars(htmlentities($_POST['name']));
        
        if($userName){
            Session::set('name',$userName);
            echo "done";
        }else{
            echo "undefine data";
        }
    }
}
$username=Session::get('name');

var_dump($username);

?>

<!DOCTYPE html>
<html>

<body>


    <form action="" method="POST">
        <label for="fname"> Username:</label><br>
        <input type="text" id="fname" name="name" value=""><br>
        <!-- <label for="lname">Age:</label><br>
        <input type="number" id="age" name="age" value=""><br><br> -->
        <input type="submit" value="Submit">
    </form>


</body>

</html>