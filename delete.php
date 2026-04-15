<?php
session_start();
require("connectionInclude.php");

//delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id']) && !isset($_POST['confirm'])) {
    $review_id = intval($_POST['review_id']);

    //check if logged in AND admin
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['logged_in_user_user_access'] === 'admin') {

        //get a5_reviews data
        $review_query = "SELECT game_name, game_review, game_rating, game_image_url, review_creation_date FROM a5_reviews WHERE review_id = $review_id";
        $review_result = $mysqli->query($review_query);

        if ($mysqli->error) {
            print "Error fetching review details: " . $mysqli->error;
        } else {
            $review_details = $review_result->fetch_assoc();

            //do you want to delete?
            if ($review_details) {
                print "<h3>Are you sure you want to delete the following review?</h3>";
                print "<table>
                        <tr>
                            <th>Game Name</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Image URL</th>
                            <th>Posted</th>
                        </tr>
                        <tr>
                            <td>" . $review_details['game_name'] . "</td>
                            <td>" . $review_details['game_review'] . "</td>
                            <td>" . $review_details['game_rating'] . "</td>
                            <td><img src='" . $review_details['game_image_url'] . "' alt='" . $review_details['game_name'] . "' height='150px' width='150px'></td>
                            <td>" . $review_details['review_creation_date'] . "</td>
                        </tr>
                      </table>";

                print '<form method="post" action="" id="deleteForm">
                        <input type="hidden" name="review_id" value="' . $review_id . '">
                        <input type="hidden" name="confirm" value="yes">
                        <button type="submit">Yes, Delete</button>
                      </form>';

               //this is kinda janky i think but it works
                print '<form method="post" action="javascript:void(0);" onsubmit="window.location=\'admin.php\';">
                        <button type="submit">No, Cancel</button>
                      </form>';
            } else {
                print "Review not found.";
            }
        }
    } else {
        //takes you to logout and then login if you arent logged in or an admin so that reviewers and non logged in people cant delete stuff
        header("Location: logout.php");
        exit();
    }
}
//yes button stuff
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id']) && isset($_POST['confirm'])) {
    $review_id = intval($_POST['review_id']);

    //check if logged in AND admin
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['logged_in_user_user_access'] === 'admin') {
        //delete data from a5_reviews
        $delete_query = "DELETE FROM a5_reviews WHERE review_id = $review_id";
        $mysqli->query($delete_query);

        if ($mysqli->error) {
            print "Delete failed: " . $mysqli->error;
        } else {
         //send user back to admin page
            header("Location: admin.php");
            exit();
        }
    } else {
        //takes you to logout and then login if you arent logged in or an admin so that reviewers and non logged in people cant delete stuff
        header("Location: logout.php");
        exit();
    }
} else {
    //send back to admin
    header("Location: admin.php");
    exit();
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assignment 05 Delete</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
<div>
        <a href="admin.php">Admin Page</a>
        <?php if (!isset($_SESSION['logged_in'])): ?>
            <a href="login.php">Log In</a>
        <?php else: ?>
            <a href="logout.php">Log Out</a>
        <?php endif; ?>
    </div>
</body>

</html>