<?php
session_start();
require("connectionInclude.php");

//get review info and sort alphabetically
$query = "SELECT review_id, game_name FROM a5_reviews ORDER BY game_name ASC";
$result = $mysqli->query($query);
if ($mysqli->error) {
    print "Query failed: " . $mysqli->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game Reviews</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h1>Game Reviews</h1>

    <ul class="review-list">
        <?php
        while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
            print '<li><a href="review.php?review_id=' . $row['review_id'] . '">' .
                  $row['game_name'] . ' Review</a></li>';
        }
        ?>
    </ul>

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

<?php $mysqli->close(); ?>