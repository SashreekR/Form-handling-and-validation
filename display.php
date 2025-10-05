<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Display Data</title>
    <link rel="stylesheet" href="crud.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
  </head>
  <body>
    <?php include "connect.php";?>

    <h2>Display Student detailes</h2>
    <div class="table_container">
        <table class="table">
        <!-- comment this atlast of program for tablehead apperanance thead=no of rows >0   
          <thead>
                <tr>
                    <th>SI No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Place</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody> -->

            <?php
            $select_query="select * from crud";
            $result=mysqli_query($con,$select_query);
            $i=1; //initiated atlast of programe  for number series
            //echo mysqli_num_rows($result);
            if($result){
                if( mysqli_num_rows($result)>0){  
                    //initiate atlast of program
                    echo "
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Place</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                <tbody>
                        " 
                while($row=mysqli_fetch_assoc($result))
                {
                $id=$row['id'];
                $username=$row['user_name'];
                $email=$row['email'];
                $phone=$row['phone'];
                $place=$row['place'];
                echo 
                "<tr>
                <td>$i</td>
                <td>$username</td>
                <td>$email</td>
                <td>$phone</td>  
                <td>$place</td>
                <td>
                    <a href='update.php?update_id=$id'>
                    <i class='fa-solid fa-pen-to-square'></i>
                    </a>
                <a href='delete.php?delete_id=$id'>
                <i class='fa-solid fa-trash'></i>
                </a>
                </td>
                </tr>";
                $i=$i+1;
                }
            }else{
                echo "<h3> class='no_records'No REcords to Display</h3>";
            }
            }
            else{
                die(mysqli_error($con));
            }
            ?>
                <tr>
                    <td>1</td>
                    <td>sash</td>
                    <td>sash@gmail.com</td>
                    <td>1234567890</td>
                    <td>Bangalore</td>
                    <td>
                        <a href="update.php">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete.php">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>ranjith</td>
                    <td>ranjith@gmail.com</td>
                    <td>1234567870</td>
                    <td>chennai</td>
                    <td>
                        <a href="update.php">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete.php">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>samuel</td>
                    <td>samuel@gmail.com</td>
                    <td>1234544490</td>
                    <td>coimbatore</td>
                    <td>
                        <a href="update.php">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete.php">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>helen</td>
                    <td>helen@gmail.com</td>
                    <td>6767567890</td>
                    <td>delhi</td>
                    <td>
                        <a href="update.php">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="delete.php">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
              
            <tbody></tbody>
        </table>
    </div>

    <div class="footer">
        <p>All Rights Reserved -made by SASH</p>
    </div>
  </body>
</html>