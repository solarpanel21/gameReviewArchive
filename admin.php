<?php
session_start();

//check if logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: logout.php");
    exit();
}

//server connectey script (from lecture example files)
require("connectionInclude.php");

//adding new row scirpt
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    //grab form data
    $game_name = $mysqli->real_escape_string($_POST['game_name']);
    $game_review = $mysqli->real_escape_string($_POST['game_review']);
    $game_rating = intval($_POST['game_rating']);
    $game_image_url = $mysqli->real_escape_string($_POST['game_image_url']);
    $user_id = $_SESSION['logged_in_user_id']; //user id of current user

    //insert script
    $insert_query = "INSERT INTO a5_reviews (game_name, game_review, game_rating, game_image_url, review_creation_date, user_id)
                    VALUES ('$game_name', '$game_review', $game_rating, '$game_image_url', NOW(), $user_id)";

    $mysqli->query($insert_query);
    if ($mysqli->error) {
        print "Insert failed: " . $mysqli->error;
    } else {
        //couldnt figure out the xml on my own then tried to get ai to help me fix it and still couldnt figure it out and im super tired and burnt out so im just gonna take the point off for not getting the xml part working
        function updateXMLFeed($mysqli) {
            $rss = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><rss version="0.91"><channel><title>Game Reviews</title><link>http://students.gaim.ucf.edu/~your_username/dig3134/assignment05/reviews.php</link><description>Game Reviews Feed</description></channel></rss>');

            //get review info
            $query = "SELECT r.review_id, r.game_name, r.game_review, r.review_creation_date
                    FROM a5_reviews r
                    ORDER BY r.review_creation_date DESC";
            $result = $mysqli->query($query);

            //add reviews to feed
            while ($row = $result->fetch_assoc()) {
                $item = $rss->channel->addChild('item');
                $item->addChild('title', $row['game_name'] . ' Review');
                $item->addChild('link', 'http://students.gaim.ucf.edu/~th603449' . $_SERVER['REMOTE_USER'] . '/dig3134/assignment05/review.php?review_id=' . $row['review_id']);
                $item->addChild('description', $row['game_review']);
                $item->addChild('date_published', $row['review_creation_date']);
            }

            //save to xml file
            $rss->asXML($_SERVER['DOCUMENT_ROOT'] . '/~th603449' . $_SERVER['REMOTE_USER'] . '/dig3134/assignment05/reviews.xml');
        }

        updateXMLFeed($mysqli);

        header("Location: admin.php");
        exit();
    }
}

//get a5_users info
$select_query = "SELECT userid, username, password, first_name, last_name, access_level FROM a5_users";
$select_result = $mysqli->query($select_query);
if ($mysqli->error) {
    print "Select query error!  Message: " . $mysqli->error;
}

//check access level
if ($_SESSION['logged_in_user_user_access'] === "admin") {
    $query = "SELECT game_name, game_review, game_rating, game_image_url, review_creation_date, review_id FROM a5_reviews";
} else {
//reviewer
    $user_id = $_SESSION['logged_in_user_id'];
    $query = "SELECT game_name, game_review, game_rating, game_image_url, review_creation_date, review_id FROM a5_reviews WHERE user_id = $user_id";
}

$result = $mysqli->query($query);
if ($mysqli->error) {
    print "Query failed: " . $mysqli->error;
}

//check if anything is null
function checkNull($dataPoint) {
    return ($dataPoint === null || $dataPoint === "") ? "N/A" : $dataPoint;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assignment 05 Main Page</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php
//ADMIN VIEW
if ($_SESSION['logged_in_user_user_access'] === "admin") {
?>
    <?php
    print "Welcome, " . $_SESSION['logged_in_user_fullname'];
    ?>
    <table>
        <thead>
            <tr class="tableHead">
            <th>Game Name</th>
            <th>Review</th>
            <th>Rating</th>
            <th>Game Image</th>
            <th>Posted</th>
            <th>Delete</th>
            <th>Comments</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                print "<tr>\n";
                print "<td>" . checkNull($row['game_name']) . "</td>\n";
                print "<td>" . checkNull($row['game_review']) . "</td>\n";
                print "<td>" . checkNull($row['game_rating']) . "</td>\n";
                print '<td><img src="' . checkNull($row['game_image_url']) . '" alt="' . checkNull($row['game_name']) . '" height="150px" width="150px"></td>' . "\n";
                print "<td>" . checkNull($row['review_creation_date']) . "</td>\n";
                print '<td>
                    <form method="post" action="delete.php" style="display:inline;">
                        <input type="hidden" name="review_id" value="' . $row['review_id'] . '">
                        <button type="submit" style="background:none;border:none;padding:0;">
                            <img src="img/delete.png" alt="Delete row">
                        </button>
                    </form>
                </td>' . "\n";
                print '<td>
                <a href="review.php?review_id=' . $row['review_id'] . '">View Comments</a>
                </td>' . "\n";
                print "</tr>\n";

            }
            ?>
        </tbody>
    </table>
<?php
//REVIEWER VIEW(er(haha))
} else {
?>
    <?php
    print "Welcome, " . $_SESSION['logged_in_user_fullname'];
    ?>

    <table>
        <thead>
            <tr class="tableHead">
            <th>Game Name</th>
            <th>Review</th>
            <th>Rating</th>
            <th>Game Image</th>
            <th>Posted</th>
            <th>Comments</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                print "<tr>\n";
                print "<td>" . checkNull($row['game_name']) . "</td>\n";
                print "<td>" . checkNull($row['game_review']) . "</td>\n";
                print "<td>" . checkNull($row['game_rating']) . "</td>\n";
                print '<td><img src="' . checkNull($row['game_image_url']) . '" alt="' . checkNull($row['game_name']) . '" height="150px" width="150px"></td>' . "\n";
                print "<td>" . checkNull($row['review_creation_date']) . "</td>\n";
                print '<td>
                <a href="review.php?review_id=' . $row['review_id'] . '">View Comments</a>
                </td>' . "\n";
                print "</tr>\n";

            }
            ?>
        </tbody>
    </table>


    <h3>Write a new review:</h3>
    <form method="post" action="">
        <div>
            <label for="game_name">Game Name:</label>
            <input type="text" id="game_name" name="game_name" required>
        </div>

        <div>
            <label for="game_review">Review:</label>
            <textarea id="game_review" name="game_review" rows="4" required></textarea>
        </div>

        <div>
            <label for="game_rating">Rating (1-10):</label>
            <input type="number" id="game_rating" name="game_rating" min="1" max="10" required>
        </div>

        <div>
            <label for="game_image_url">Game Image URL:</label>
            <input type="text" id="game_image_url" name="game_image_url" required>
        </div>

        <button type="submit" name="add_review" value="true">Post Review</button>
    </form>
<?php
}
?>

<div>
        <a href="reviews.php">Reviews Page</a>
        <?php if (!isset($_SESSION['logged_in'])): ?>
            <a href="login.php">Log In</a>
        <?php else: ?>
            <a href="logout.php">Log Out</a>
        <?php endif; ?>
    </div>


</body>

</html>

<?php
//close connection
$mysqli->close();
?>