<?php 
define('localHost','localhost');
define('userName','root');
define('passWord','');
define('dbname','staradmin');


function connect(){
    $conn = mysqli_connect(localHost, userName, passWord, dbname);

    return $conn;
  
}

function query($q){
       $conn=connect();
   
    $result=mysqli_query($conn,$q);
   
    return $result;
}

function getcategories(){
    return query('select * from departments');
}
function gettodolist($catid){
    return query("SELECT * FROM todolist WHERE deptid = $catid");
}
?>
