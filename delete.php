<?php
include "connect.php"; 
 if(isset($_GET['delete_id'])){
    $delid=$_GET['delete_id'];
    echo $delid;

    $delete_query="delete from crud where id=$delid";
    $result=mysqli_query($con,$delete_query);
    if($result){
        echo "<script>
            alert('record deleted successfully');
            window.location.href = 'display.php';
            </script>";
    }else{         
        die(mysqli_error($con));
    }
 }
?>