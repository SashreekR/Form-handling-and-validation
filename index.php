<?php  
include 'connect.php';
//this for error message to display
$username_msg=" username should between 3 and 30 chars";
$place_msg="place should between 3 and 30 chars";
$invalid_email="Email is Invalid";
$phone_msg="phone number should be 10 digits";
$fill_all_fields="please fill all fields";// for empty()
$existing_user_email_error="username or email already exist";

$error_msg =[]; //crreated empty array
// stores like $error_msg["$username_msg","$place_msg"];


if(isset($_POST['submit'])){ 

 //----------------- GETS INPUTS SAFELY ---------------------\\   
    //htmlspecialchars()
    $username=htmlspecialchars($_POST['username']);
    // $username=mysqli_real_escape_string($_POST['username']);
    $email=$_POST['email'];
    //$phone=$_POST['phone'];
    //preg_replace(pattern, replacement, subject, limit, &count)
    $phone=preg_replace('/[^0-9]/','',$_POST['phone']);//remove non-numeric
    $place =htmlspecialchars($_POST['place']);

//----------------------- REMOVES SAPCES AND FORMAT -----------------------\\   
    //str_replace(search,replace,string,count)
    $username=str_replace(" ","",$username);
    $place=str_replace(" ","",$place);

    //ucfirst(str) & strlower(str)
    $username=ucfirst(strtolower($username));
    $place=ucfirst(strtolower($place));

//-----------------------------CHECS FOR EMPTY FIELDS ---------------------------//    
    //if the input fields are empty thn we should get error msg so, empty()
   if (empty($username) || empty($email) || empty($phone) || empty($place)){
        $error_msg[]=$fill_all_fields;
   }else   //if there is no empty input only thn ,it continues to process.
   {     
    //---------VALIDATE USER NAME LENGHT-----------//
   if( strlen($username)<3 || strlen($username)>30){
    // (||-or) , condition- chars between 3 to 30

        //if the condition is false
        $error_msg[]=$username_msg;
        //this empty array stores username_msg and prints its value
   }

    //---------VALIDATE PLACE LENGHT-----------//   
    if( strlen($place)<3 || strlen($place)>30){
        //if the condition is false
        $error_msg[]=$place_msg;
        //this empty array stores username_msg and prints its value
   }

   //---------VALIDATE EMAIL-----------//
   if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',$email))
    { //adding REGULAR expression - user can enter only special char which is specified in this expression .
        $error_msg[]=$invalid_email;
   }

   //---------VALIDATE PHONE-----------//
   if(strlen($phone)!==10 || !ctype_digit($phone) || $phone<=0){
        $error_msg[]=$phone_msg;
   }
//----------------INSERT DATA ONLY IF NO ERROR----------------------------//     
 
   if(empty($error_msg))
    { 
        //---------CHECKING IF USERNAME OR EMAIL ALREADY EXISTS-----------//
        $check_query="SELECT * FROM validate WHERE username='$username' OR email='$email'";
        $check_query = mysqli_query($con,$check_query);

        if(!$check_query){
            echo "<script>alert('Error Checking existing data')</script>";
        }
        if(mysqli_num_rows($check_query)>0){
            $error_msg[]=$existing_user_email_error;
            //echo $existing_user_error;
        }
        else{
            //SANITIZING while data insertion in db.
            $username=mysqli_real_escape_string($con,$username);
            $email=mysqli_real_escape_string($con,$email);
            $phone=mysqli_real_escape_string($con,$phone);
            $place=mysqli_real_escape_string($con,$place);

            $insert_query="INSERT INTO validate (username,email,phone,place) VALUES ('$username','$email','$phone','$place')";
            $result=mysqli_query($con,$insert_query);

            if($result){
                echo "<script>alert('Data inserted successfully')</script>";
                echo "<script>window.open('index.php','_self')</script>";
            }else{
                die(mysqli_error($con));
            }
        }       
    }
  
} 

}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
    <link rel="stylesheet" href="style.css?v1=a">
</head>
<body>
<div class="form_container">
  <h1 class="heading">Form Validation</h1>
  <?php  
  if(in_array($fill_all_fields,$error_msg)){ //concatinating the string
        echo '<span class="error_messages" id="all_fields_error">'.$fill_all_fields.'</span>';}
  ?>  
  <div>
    <div class="form_group" id="user_email_exist">
        <span class="error_messages"><?php
        echo isset($existing_user_email_error)?
        $existing_user_email_error:"";?>
        </span>
    </div>
  </div>
  <div>
    <form action="" method="post">
      <input type="text" name="username" placeholder="Enter your username"  class="input_field"  autocomplete="off"/>

      <?php
      if(in_array($username_msg,$error_msg)){ //concatinating the string
        echo '<span class="error_messages">'.$username_msg.'</span>';
      }
      ?>

      <input type="email" name="email" placeholder="Enter your email"  class="input_field" autocomplete="off"/>

      <?php
      if(in_array($invalid_email,$error_msg)){ //concatinating the string
        echo '<span class="error_messages">'.$invalid_email.'</span>';
      }
      ?>

      <input type="number" name="phone" placeholder="Enter your phone" class="input_field" autocomplete="off"/>

      <?php
      if(in_array($phone_msg,$error_msg)){ //concatinating the string
        echo '<span class="error_messages">'.$phone_msg.'</span>';
      }
      ?>

      <input type="text" name="place" placeholder="Enter your place"  class="input_field" autocomplete="off"/>

      <?php
      if(in_array($place_msg,$error_msg)){ //concatinating the string
        echo '<span class="error_messages">'.$place_msg.'</span>';
      }
      ?>
      
      <button type="submit" class="btn" name="submit">Submit Form</button>
    </form>
</div>
</div>

<!-- JS code to clear input fields -->
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const form = document.querySelector('form');
        const inputFields = form.querySelectorAll('input');
        const allFieldsError =document.getElementById('all_fields_error');
        const userEmailError= document.getElementById('user_email_exist');

        inputFields.forEach(function(input) {
            input.addEventListener('focus', function() {
                if (allFieldsError) {
                    allFieldsError.textContent = ''; // Clear the "Please fill in all fields" error
                    
                }
                if(userEmailError){
                    userEmailError.textContent='';
                }

                const errorSpan = this.nextElementSibling;
                if (errorSpan && errorSpan.classList.contains('error_messages')) {
                    errorSpan.textContent = '';
                }
            });
        });
    })
</script>
</body>
</html>