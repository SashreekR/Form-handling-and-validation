
<?php
include "connect.php"; 
 //we use $_GET to access the url value
 //<a href='update.php?update_id=$id'> because $id is need to be update_id
 if(isset($_GET['update_id'])){
    $uid=$_GET['update_id'];
    echo $uid;

//SELECT//
    $select_query="select * from crud where id=$uid";
    $result=mysqli_query($con,$select_query);
     if($result){
            $row=mysqli_fetch_assoc($result);
            $username=$row['user_name'];
            $email=$row['email'];
            $phone=$row['phone'];
            $place=$row['place'];
            
            //here the selected query is updating 
            // update query
            //form in post() so,$_post used
            if(isset($_POST['update'])){
                $username_update=$_POST['username'];
                $email_update=$_POST['email'];
                $phone_update=$_POST['phone'];
                $place_update=$_POST['place'];
            
                //update command sql database
                $update_query="update crud set user_name='$username_update',
                email='$email_update',phone='$phone_update',
                place='$place_update' where id=$uid";

                $result_query=mysqli_query($con,$update_query);
                if($result_query){
                    echo "<script>
                            alert('data updated successfully');
                            window.location.href = 'display.php';
                            </script>";
                   // header('location: display.php');        
                }else{
                    die(mysqli_error($con));
                }
            
            }
        }
    else{
       die(mysqli_error($con));
    }
     } 
 
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UPDATE data in php</title>
    <link rel="stylesheet" href="crud.css">
  </head>   
  <body>

    <div class="form_container">
        <form action="" method="post">
            <fieldset>
                <legend>Edit Details</legend>
                <label for="username"></label>
                <span>Username
                    <span class="required">*</span>
                </span>
                <input type="text" placeholder="Enter you UserName"
               name="username" autocomplete="off"
               value="<?php echo $username;?>">

                <label for="email"></label>
                <span>Email
                    <span class="required">*</span>
                </span>
                <input type="email" placeholder="Enter you Email"
                name="email" autocomplete="off"
                value="<?php echo  $email;?>"/>


                <label for="phone"></label>
                <span>Phone
                    <span class="required">*</span>
                </span>
                <input type="number" placeholder="Enter your Mobile"
                name="phone" autocomplete="off"
                value="<?php echo $phone;?>"/>

                <label for="place"></label>
                <span>Place
                    <span class="required">*</span>
                </span>
                <input type="text" name="place" 
                placeholder="Enter your place"
                autocomplete="off"
                value="<?php echo $place; ?>"/>

                <input type="submit"
                class="submit_btn" name="update"
                value="Update"/>

            </fieldset>
        </form>