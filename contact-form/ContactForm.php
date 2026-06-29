<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glass Contact Form</title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="contact-form">
        <h1>CONTACT FORM</h1>
        <p>We usually respond within 24 hours</p>
    </div>

    <div class="contact-us">
       <form action="save.php" method="post">

           <div class="input-box">
               <i class="fa fa-user"></i>
               <input type="text" name="fname" class="form-control" placeholder="First Name" required>
           </div>

           <div class="input-box">
               <i class="fa fa-user"></i>
               <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
           </div>

           <div class="input-box">
               <i class="fa fa-envelope"></i>
               <input type="email" name="email" class="form-control" placeholder="Email Address" required>
           </div>

           <div class="input-box">
               <i class="fa fa-phone"></i>
               <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required>
           </div>

           <input type="submit" class="submit" value="Submit">

       </form>
    </div>

</body>
</html>
