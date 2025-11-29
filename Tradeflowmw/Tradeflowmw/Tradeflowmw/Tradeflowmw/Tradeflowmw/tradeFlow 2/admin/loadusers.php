<?php
include "../functions/readmydb.php";
include "../functions/config.php";

$sql = "SELECT * FROM `users` ORDER BY `ID` DESC";
$myrows = pdoSelectCols($sql);
$c = 0;

$adduser ="<button id='addUserBtn' class='btn btn-primary'><i class='fas fa-user-plus'></i> Add Admin</button>";

$table = "<table id='dataTable' class='table'><thead><tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>$adduser</th></tr></thead><tbody>";

foreach ($myrows as $myrow) {
    $c++;
    $user_id = $myrow['ID'];
    $username = $myrow['username'];
    $email = $myrow['email'];
    $role = $myrow['role'];

    $edit = "<button class='btn btn-warning profile-btn' 
    data-username='$username' 
    data-email='$email' 
    data-role='$role'>
    <i class='fas fa-eye'></i>
    </button>";

    $delete = "<button id='$user_id' class='btn btn-danger delete-btn dilitibtn'><i class='fas fa-trash-alt'></i></button>";

    $table .= "<tr class='trow'><td>$c</td><td>$username</td><td>$email</td><td>$role</td><td>$delete   $edit</td></tr>";
}
//-------------------------------------------------------------------
/*$uname = "<input type='text' name='username' class='form-control' placeholder='Username'>";
$email = "<input type='email' name='email' class='form-control' placeholder='Email'>";
$save = "<button class='btn btn-primary'>Save <i class='fas fa-save'></i></button>";
$table .= "</tbody><tfoot><tr><th>#</th><th>$uname</th><th>$email</th><th>$save</th></tr></tfoot></table>";*/
//--------------------------------------------------------------------
$info = array();
$info['table'] = $table;
echo json_encode($info);
?>
