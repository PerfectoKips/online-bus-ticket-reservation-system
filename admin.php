<?php
include "db.php";

$result =
mysql_query($conn,"SELECT FROM bookings");
?>

<h2>All Bookings</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Route</th>
        <th>Seat</th>
        <th>Date</th>
</tr>

<?php

  while($row = mysqqli_fetch_assoc($result)){
    echo <tr>
    <td>".$row['name']."</td>
    <td>".$row['phone']."</td>
    <td>".$row['route']."</td>
    <td>".$row['seat']."</td>
    <td>".$row['date']."</td>
    </tr>";
    }
 ?>
    </table>