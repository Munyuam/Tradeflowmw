<?php
session_start();
include 'conn.php';
$id1 = $_SESSION['id'];

// Fetch unread notifications related to the user
$sql2 = "SELECT * FROM comments WHERE rid='$id1' AND is_viewed=0"; // Only fetch unread notifications
$result = mysqli_query($conn, $sql2);
$count = mysqli_num_rows($result);

// Fetch all users
$sql3 = "SELECT * FROM user";
$pass = mysqli_query($conn, $sql3);
$response = '';

// Loop through notifications and build the response
while ($row = mysqli_fetch_array($result)) {
    mysqli_data_seek($pass, 0); // Reset pointer for user data
    while ($row2 = mysqli_fetch_array($pass)) {
        $sender = $row2['id'];
        if ($sender == $row['sid']) {
            $response .= "<div class='notification-item'>" .
                         "<div class='notification-subject'>" . $row2["fullname"] . " " . $row["notif"] . "</div>" .
                         "</div>";
        }
    }
}

// Mark all notifications as viewed after fetching
if ($count > 0) {
    $sql_update = "UPDATE comments SET is_viewed=1 WHERE rid='$id1'";
    mysqli_query($conn, $sql_update);
}

// Return the response containing notifications
if (!empty($response)) {
    echo $response;
} else {
    echo "<div class='notification-item'>No new notifications</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>message</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="notification-demo-style.css" type="text/css">
    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script type="text/javascript">
    function myFunction() {
        $.ajax({
            url: "view_notification.php", // File that returns the notifications
            type: "POST",
            processData: false,
            success: function (data) {
                $("#notification-count").remove(); // Counter is removed once viewed
                $("#notification-latest").show(); // Show the dropdown
                $("#notification-latest").html(data); // Insert the notifications
            },
            error: function () {
                alert('Error fetching notifications.');
            }
        });
    }

    $(document).ready(function () {
        // Hide the dropdown when clicking outside the notification icon
        $('body').click(function (e) {
            if (e.target.id != 'notification-icon' && !$(e.target).closest("#notification-latest").length) {
                $("#notification-latest").hide(); // Hide the dropdown when clicking outside
            }
        });
    });
</script>


</head>
<style>
   
</style>
<body>
<div class="demo-content">
<div id="notification-header">
    <div style="position:relative">
        <button id="notification-icon" name="button" onclick="myFunction()" class="dropbtn">
            <!-- Notification count shows only if there are new messages -->
            <span id="notification-count"><?php if ($count > 0) { echo $count; } ?></span>
            <img src="notification-icon.png" />
        </button>
        <div id="notification-latest" style="display:none;"></div> <!-- Notifications will be shown here -->
    </div>
</div>



    <?php if (isset($message)) { ?> <div class="error"><?php echo $message; ?></div> <?php } ?>
    <?php if (isset($success)) { ?> <div class="success"><?php echo $success; ?></div> <?php } ?>

    
        <div class="user-container">
            <?php
            // Include database connection
            include 'conn.php';

            // Check if the session id is set
            if (isset($_SESSION['id'])) {
                $id = $_SESSION['id'];
              
                // Query to fetch users
                $im = "SELECT * FROM user";
                $records = mysqli_query($conn, $im);

             
                while ($result1 = mysqli_fetch_assoc($records)) {
                    echo '
                    <form name="frmNotification" id="frmNotification" action="target.php" method="post">
                    <div class="user-card">
                        <img src=""  class="user-avatar">
                        <h3 class="user-name">' . ucwords($result1['fullname']) . '</h3>
                        <p class="user-description">Music lover, Traveler, and Blogger</p>
                        <div class="user-actions">
                            <input type="hidden" value="' .$id . '" name="sid">
                            <input type="hidden" value="' . $result1['id'] . '" name="rid">
                            <input type="hidden" value="commented on your post" name="co">
                            <input type="hidden" value="liked on your post" name="li">
                            <input type="hidden" value="following you" name="fo">
                            <button class="btn comment" type="submit" name="com">Comment</button>
                            <button class="btn like" type="submit" name="like">Like</button>
                            <button class="btn follow" type="submit" name="foll">Follow</button>
                        </div>
                    </div>
                    </form>';
                }
            } else {
                echo '<p>No user data found. Please login.</p>';
            }
            ?>
        </div>
        </div>
    
</div>
</body>
</html>
