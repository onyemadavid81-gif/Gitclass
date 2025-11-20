<?php

$firstname =  $_POST['fname'];
$lastname =  $_POST['lname'];
$Gender =  $_POST['gender'];
$Dateofbirth =  $_POST['dob'];
$Stateoforigin =  $_POST['state'];
$Qualification =  $_POST['qualification'];
$Classofdegree =  $_POST['degreeClass'];




 if($firstname == '')
 {
    echo 'Please enter your firstname. <a href="index.php">Go back</a>';
    exit;
 }


 if($lastname == '')
 {
     echo 'Please enter your lastname. <a href="index.php">Go back</a>';
    exit;
 }


if($Gender == '')
{
     echo 'Please enter your gender. <a href="index.php">Go back</a>';
    exit;
 
}
if($Dateofbirth == '')
{
     echo 'Please enter your date of birth. <a href="index.php">Go back</a>';
    exit;
 
}
if($Stateoforigin == '')
{
     echo 'Please enter your state. <a href="index.php">Go back</a>';
    exit;
 
}
if($Qualification == '')
{
     echo 'Please enter your qualification. <a href="index.php">Go back</a>';
    exit;
 
}
if($Classofdegree == '')
{
     echo 'Please enter your degree. <a href="index.php">Go back</a>';
    exit;
 
}





 $content = 'Below are the information that was submitted on the website'."\n"
 .'Firstname: '.$firstname."\n"
 .'Lastname: '.$lastname."\n"
 .'Gender: '.$Gender."\n"
 .'Date of birth: '.$Dateofbirth."\n"
 .'State of origin: '.$Stateoforigin."\n"
 .'Qualification: '.$Qualification."\n"
 .'Class of degree: '.$Classofdegree."\n";
 


 $file = fopen('result.txt', 'a');
 fwrite($file, $content);  
 fclose($file);


 echo '<h2>Thank you '.$firstname.'</h2>';

echo '<p>A representative of our company will contact you within the next 24 hours.</p>';

  ?>



 