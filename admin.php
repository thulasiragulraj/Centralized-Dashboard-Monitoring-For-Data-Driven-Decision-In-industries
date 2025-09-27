<?php
 	include("dbconnect.php");
	extract($_POST);
	session_start();

if(isset($_POST['btn']))
{
$qry=mysql_query("select * from admin where name='$uname' && psw='$password'");
$num=mysql_num_rows($qry);
if($num==1)
{
?>
<script language="javascript">
	alert("Login  Successfully..");
	window.location.href="adminhome.php";
	</script>
	<?php
}
else
{
echo "<script>alert('User Name Password Wrong.....')</script>";

}
}
?> 


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
    <title>Login | CourseCave</title>
</head>

<body>
<style>
/* Permanent Blue Button */
.button {
    width: 100%;
    padding: 12px;
    background: #0413d3 !important; /* Blue color (Permanent) */
    color: white !important;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    text-transform: uppercase;
    transition: 0.3s ease-in-out;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    margin-top: 10px;
}

/* Hover Effect */
.button:hover {
    background: #021099 !important; /* Slightly darker blue */
}

/* Active Click Effect */
.button:active {
    transform: scale(0.98);
}

/* Back Button Styling */
.back-button {
    background: #6c757d !important; /* Gray color */
}

.back-button:hover {
    background: #5a6268 !important; /* Darker gray */
}
</style>

<div class="container" id="container">
    <div class="form-container sign-in">
       <form id="form1" name="form1" method="post" action="">
            <h1>ADMIN LOGIN</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <span>or use your username password</span>
            <input name="uname" type="text" id="uname" placeholder="Username" required />
            <input name="password" type="password" id="password" placeholder="Password" required/> 
            <a href="#">Forget Your Password?</a>
            <input name="btn" type="submit" id="btn" value="Login" class="button"/>
            <input type="button" value="Back" class="button back-button" onClick="history.back()"/>
        </form>
    </div>




        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Admin!</h1>
                    <p>Enter your  details correctly</p>
                    
                </div>
            </div>
        </div>
    </div>

    <script src="js/login.js"></script>
</body>

</html>