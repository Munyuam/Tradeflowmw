<?php
include "DBaccess/DBusers.php";
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$sid = $_SESSION['user_id'];  
$postID = $_POST['postID'];
$sbID = $_POST['c']; 
$follow = $_POST['message'];
$liked = $_POST['likedMessage'];
$comment = $_POST['comment'];

function respond($status, $message) {
    echo json_encode(['status' => $status, 'message' => $message]);
    exit();
}

error_log("Post ID: " . $postID);
error_log("Business ID: " . $sbID);
error_log("Liked Message: " . $liked);
error_log("User ID (sid): " . $sid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($sbID)) {
        error_log("SBID received: $sbID");

        if (empty($sbID)) {
            error_log("Missing parameters: Post ID or Business ID is not set.");
            respond('error', 'Invalid input parameters.');
        }

        $sbID = mysqli_real_escape_string($conn, $sbID);
        $sid = mysqli_real_escape_string($conn, $sid);
        $postID = mysqli_real_escape_string($conn, $postID);

        $query = "SELECT * FROM `notifications` WHERE `ID` = '$sbID'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $rid = $row['ID'];  

                if (!empty($follow)) {
                    $foll = "You have a new follower";
                    $sql = "INSERT INTO `notifications` (sid, rid, SBID, postid, notif) VALUES ('$sid', 0, '$sbID', 0, '$foll')";
                    error_log("Executing SQL for follow: $sql");
                    $notificationResult = mysqli_query($conn, $sql);

                    if ($notificationResult) {
                        respond('success', 'Follow notification for sbID sent successfully.');
                    } else {
                        error_log("SQL error (Follow): " . mysqli_error($conn));
                        respond('error', 'Failed to send follow notification for sbID.');
                    }
                }

                elseif (!empty($liked)) {
                    $like = "Your post was liked"; 

                    $checkSql = "SELECT * FROM `notifications` WHERE postid = '$postID' AND `SBID` = '$sbID'";
                    $checkResult = mysqli_query($conn, $checkSql);

                    if (mysqli_num_rows($checkResult) > 0) {
                        respond('error', 'You have already liked this post.');
                    } else {
                        $sql = "INSERT INTO `notifications` (sid, rid, SBID, postid, notif) VALUES ('$sid', 0, '$sbID', '$postID', '$like')";
                        error_log("Executing SQL for like: $sql");
                        $notificationResult = mysqli_query($conn, $sql);

                        if ($notificationResult) {
                            respond('success', 'Like notification for sbID sent successfully.');
                        } else {
                            error_log("SQL error (Like): " . mysqli_error($conn));
                            respond('error', 'Failed to send like notification for sbID.');
                        }
                    }
                }

                elseif (!empty($comment)) {
                    $comm = "You have a new comment";
                    $sql = "INSERT INTO `notifications` (sid, rid, SBID, postid, notif) VALUES ('$sid', 0, '$sbID', 0, '$comm')";
                    error_log("Executing SQL for comment: $sql");
                    $notificationResult = mysqli_query($conn, $sql);

                    if ($notificationResult) {
                        respond('success', 'Comment notification for sbID sent successfully.');
                    } else {
                        error_log("SQL error (Comment): " . mysqli_error($conn));
                        respond('error', 'Failed to send comment notification for sbID.');
                    }
                }

            } else {
                error_log("No entry found with this sbID: $sbID");
                respond('error', 'No entry found with this sbID: ' . $sbID);
            }
        } else {
            error_log("Query failed: " . mysqli_error($conn));
            respond('error', 'Error executing query for sbID: ' . $sbID);
        }
    } else {
        respond('error', 'No valid identifier (id or sbID) provided.');
    }
} else {
    respond('error', 'Invalid request method.');
}
?>
