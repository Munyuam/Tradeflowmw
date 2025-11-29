<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin role</title>
          <!-- Link to Font Awesome for cow icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Alertify CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/css/alertify.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/css/themes/default.min.css" />
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">

    <!-- Custom Styles for Background -->
      <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Alertify JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/alertify.min.js"></script>

    <!-- DataTables Responsive CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

    
    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <style>
        .hide {
            display: none;
        }
        @keyframes appear {
            0% { opacity: 0; transform: translateY(-100px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

</head>
<body>
<div id="maincontainer" class="container-fluid">
    <div id="table" class="table-responsive mt-2 m-4"></div>
    <!--register Modal -->
    <div id="adduser-modal" class="hide" style="animation: appear 0.5s ease; background-color: rgba(0, 0, 0, 0.8); position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1050;">
        <div class="container" style="max-width: 500px; margin: 150px auto; background-color: #fff; padding: 20px; border-radius: 8px;">
            <h4>Add User Here<button class="btn btn-danger float-end close-modal">X</button></h4>
            <input type="text" class="form-control my-3" id="username" placeholder="Username" required>
            <input type="email" class="form-control my-3" id="email"  placeholder="Email">
            <select name="role" id="role" class="form-control my-3">
                <option value="admin">Admin</option>
            </select>
            <input type="password" class="form-control my-3" id="password"  placeholder="password" required>
            <button id="save-user" class="btn btn-primary w-100">Submit</button>
        </div>
    </div>
    <!--edit modal -->
    <div id="profile-modal" class="hide" style="animation: appear 0.5s ease; background-color: rgba(0, 0, 0, 0.8); position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1050;">
        <div class="container" style="max-width: 500px; margin: 150px auto; background-color: #fff; padding: 20px; border-radius: 8px;">
            <h4>Edit User Info Here<button class="btn btn-danger float-end close-profilemodal">X</button></h4>
            <hr>
            <h5><i class="fas fa-user"></i> : <span id="uname"></span></h5>
            <hr>
            <h5><i class="fas fa-envelope"> : </i><span id="emel"></span></h5>
            <hr>
            <h5><i class="fas fa-user-tag"> : </i><span id="rol"></span></h5>
        </div>
    </div>

<script>
    $(function () {
        $("#table").on("click",".profile-btn",function(e){
            e.preventDefault();
            var user_id = $(this).attr("data-user-id");
            var username = $(this).attr("data-username");
            var email = $(this).attr("data-email");
            var role = $(this).attr("data-role");
            $("#uname").html(username);
            $("#emel").html(email);
            $("#rol").html(role);
            $("#profile-modal").removeClass("hide");

        });
        //---------------------------------------------
        $("#table").on("click",".dilitibtn",function(){
            var id = $(this).attr("id");
            var url = "deleteuser.php";
            $.post(url,{id:id},function(data,status){
                var info = JSON.parse(data);
                alertify.alert(info.msg);
                listUsers();
            });
        });
        //------------------------------------------------
        $("#save-user").on("click", function (e) {
            e.preventDefault();
            var UserName = $("#username").val();
            var Email = $("#email").val();
            var role = $("#role").val();
            var Password = $("#password").val();

            if (!UserName || !Email || !role || !Password) {
            alertify.error("All fields are required!");
            return false; // Stop further execution
            }
            
            $.post("registerUser.php",{
                username: UserName,
                email: Email,
                role: role,
                password : Password
            }, function (data, status) {
                //$("#testing").html(data);
                var info = JSON.parse(data);
                if(info.flag==="exist"){
                    alertify.error(UserName +" already exist");
                    return;
                }else{
                    alertify.alert(info.msg);
                    removeModal();
                    listUsers();
                }
                 
            }); 
        });
        $("#table").on("click","#addUserBtn", function (e) {
            e.preventDefault();
            $("#adduser-modal").removeClass("hide");
        });
        $(".hide").on("click",".close-modal", function (e) {
            e.preventDefault();
            removeModal()
        });
        $(".hide").on("click",".close-profilemodal", function (e) {
            e.preventDefault();
            $("#profile-modal").addClass("hide");
        });
        //-------------------------------------------------
       
        //------------------------------------------------
        function removeModal(){
            $("#adduser-modal").addClass("hide");
        };
        //--------------------------------------------------
        function listUsers() {
            var path = "main";
            var url = "loadusers.php";

            $.post(url, { path: path }, function (data, status) {
                var info = JSON.parse(data);

                // Dynamically load the table into the DOM
                $("#table").html(info.table);

                // Initialize DataTables with responsive option
                $("#dataTable").DataTable({
                    paging: true,         // Enable pagination
                    searching: true,      // Enable search box
                    ordering: true,       // Enable column sorting
                    info: true,           // Show table info
                    responsive: true      // Enable responsive layout
                });
            });
        }

        // Call the function to load users and initialize the table
        listUsers();
    });
</script>

</body>
</html>