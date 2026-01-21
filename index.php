<?php 
$Name = "Catherine Zoe Pagunsan Comighod";
$Age = "17";
$Turning_age = "18";
$Birthday = "September 13";
$school_Id = "QC100031";
$Address = "19 Aptiong St. Palanas B, Brgy. Vasra, Quezon City";
$School= "World Citi Colleges";
$school_Address = "960 Aurora Blvd., Quezon City, 1109";
$Hobby = "Playing online games";
$Strand = "Information And Communications Technology";
$fav_colors = "purple, pink, pastel yellow";
$fav_songs = "Ang Balikat at Baywang by Ian Quiruz, Sienna, and Heavy by The Marias, It's Fine by Rhyu";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hi!</h1>
    <h2>I'm <?php print($Name) ?></h2>
    <h2>I'm <?php print($Age) ?> years old and about to turn <?php print($Turning_age) ?> this <?php print($Birthday) ?></h2>
    <h2>Address: <?php print($Address) ?></h2>
    <h2>Favorite Colors: <?php print($fav_colors) ?></h2>
    <h2>Hobby: <?php print($Hobby) ?></h2>
    <h2>Favorite Songs: <?php print($fav_songs) ?></h2>
    <h2>Schoool: <?php print($School) ?> as a Grade 12 Student</h2>
    <h2>School Address: <?php print($school_Address) ?></h2>
    <h2>Strand: <?php print($Strand) ?></h2>
</body>
</html>