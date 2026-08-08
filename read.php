<?php
include ("./config/config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Queries</title>
</head>

<body>

    <table>
        <tr>
            <th> Id </th>
            <th> Name </th>
            <th> massage </th>
            <th> Action </th>
        </tr>
        <?php 
          
          $Select_query = "SELECT * FROM queries";
          $execute = mysqli_query($connection, $Select_query);
          while($display = mysqli_fetch_array($execute)){
        ?>
         <tr>
            <td> <?php echo $display ['query_id'] ?>  </td>
            <td><?php echo $display['query_name']?></td>
            <td><?php echo $display['query_message']?></td>
            <td>
                <a href="">Edit</a>
                <a href="">Delete</a>
            </td>
         </tr>
         <?php
          }
         ?>










    </table>









</body>

</html>