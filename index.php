<!DOCTYPE html>
<html>
    <head>
        <title>Bus Booking</title>
        <link rel="stylesheet" href="style.css">
    </head>
 <body>
    <h2>Online Bus Ticket Reservation</h2>
    <form action="book.php" method="POST">

    <input type="text" name="name" placeholder="Your Name" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>

     <select name="route">
        <option>Nairobi - Kisumu</option>
        <option>Nairobi - Eldoret</option>
        <option>Nairobi - Mombasa</option>
     </select><br><br>

   <input type="number" name="seat" placeholder="Seat No" required><br><br>

   <input type="date" name="date" required><br><br>

    <button type="submit">Book Ticket</button>

    </form>

    </body>
</html>