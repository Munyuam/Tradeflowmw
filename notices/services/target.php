<?php
include "DBaccess/DBusers.php";
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$sid = $_POST['id'];
$postID = $_POST['postID'];
$sbID = $_POST['c']; 
$follow = $_POST['message'];
$liked = $_POST['likedMessage'];
$comment = $_POST['comment'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($sid)) {
        error_log("SID received: $sid");

        $query = "SELECT * FROM `b_registration` WHERE `ID` = '$sid'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $row = mysqli_fetch_assoc($result);

            if ($row) {
                if (!empty($follow)) {
                    $foll = "You have a new follower";
                    $rid = $row['ID'];

                    $sql = "INSERT INTO `notifications` (`sid`, `rid`, `SBID`, `postid`, `message`) VALUES ('$sid', '$rid', 0, 0, '$foll')";
                    $notificationResult = $conn->query($sql);

                    if ($notificationResult) {
                        echo json_encode(['status' => 'success', 'message' => 'Follow notification sent successfully.']);
                    } else {
                        error_log("SQL error: " . mysqli_error($conn));
                        echo json_encode(['status' => 'error', 'message' => 'Failed to send follow notification.']);
                    }
                    exit();
                }
                elseif (!empty($liked)) {
                    $like = "Your post was liked";
                    $rid = $row['ID'];

                    $checkSql = "SELECT * FROM `notifications` WHERE postid = '$postID' AND sid = '$sid' AND `message` = '$like'";
                    $checkResult = mysqli_query($conn, $checkSql);

                    if (mysqli_num_rows($checkResult) > 0) {
                        echo json_encode(['status' => 'error', 'message' => 'You have already liked this post.']);
                        exit();
                    } else {
                        $sql = "INSERT INTO `notifications` (sid, rid, SBID, postid, `message`) VALUES ('$sid', '$rid', 0, '$postID', '$like')";
                        $notificationResult = $conn->query($sql);

                        if ($notificationResult) {
                            echo json_encode(['status' => 'success', 'message' => 'Like notification sent successfully.']);
                        } else {
                            error_log("SQL error: " . mysqli_error($conn));
                            echo json_encode(['status' => 'error', 'message' => 'Failed to send like notification.']);
                        }
                    }
                    exit();
                }
                elseif (!empty($comment)) {
                    $comm = "You have a new comment";
                    $rid = $row['ID'];

                    $sql = "INSERT INTO `notifications` (sid, rid, SBID, postid, `message`) VALUES ('$sid', '$rid', 0, 0, '$comm')";
                    $notificationResult = $conn->query($sql);

                    if ($notificationResult) {
                        echo json_encode(['status' => 'success', 'message' => 'Comment notification sent successfully.']);
                    } else {
                        error_log("SQL error: " . mysqli_error($conn));
                        echo json_encode(['status' => 'error', 'message' => 'Failed to send comment notification.']);
                    }
                    exit();
                }
            } else {
                error_log("No user found with this ID: $sid");
                echo json_encode(['status' => 'error', 'message' => 'No user found with this ID: ' . $sid]);
            }
        } else {
            error_log("Query failed: " . mysqli_error($conn));
            echo json_encode(['status' => 'error', 'message' => 'Error executing query for ID: ' . $sid]);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
