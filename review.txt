<?php
session_start();
require("connectionInclude.php");

if (!isset($_GET['review_id'])) {
    header("Location: reviews.php");
    exit();
}

$review_id = intval($_GET['review_id']);

//get review info
$review_query = "SELECT r.game_name, r.game_review, r.game_rating, r.game_image_url,
                r.review_creation_date, u.first_name, u.last_name
                FROM a5_reviews r
                JOIN a5_users u ON r.user_id = u.userid
                WHERE r.review_id = $review_id";
$review_result = $mysqli->query($review_query);

if ($mysqli->error) {
    print "Error fetching review: " . $mysqli->error;
    exit();
}

$review = $review_result->fetch_assoc();

if (!$review) {
    print "Review not found.";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment']) && isset($_SESSION['logged_in'])) {
    $comment = $mysqli->real_escape_string($_POST['comment']);
    $user_id = $_SESSION['logged_in_user_id'];

    $insert_query = "INSERT INTO a5_comments (user_id, review_id, comment, comment_creation_date)
                    VALUES ($user_id, $review_id, '$comment', NOW())";

    $mysqli->query($insert_query);
    if ($mysqli->error) {
        print "Error adding comment: " . $mysqli->error;
    } else {
        //redirect
        header("Location: reviews.php");
        exit();
    }
}

//get comment info
$comments_query = "SELECT c.comment, c.comment_creation_date, u.first_name, u.last_name
                  FROM a5_comments c
                  JOIN a5_users u ON c.user_id = u.userid
                  WHERE c.review_id = $review_id
                  ORDER BY c.comment_creation_date ASC";
$comments_result = $mysqli->query($comments_query);

if ($mysqli->error) {
    print "Error fetching comments: " . $mysqli->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $review['game_name']; ?> Review</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="review-container">
        <h1><?php print $review['game_name']; ?> Review</h1>

        <div class="review-details">
            <img src="<?php print $review['game_image_url']; ?>" alt="<?php print $review['game_name']; ?>" height="150px" width="150px">
            <p class="rating">Rating: <?php print $review['game_rating']; ?>/10</p>
            <p class="review-text"><?php print $review['game_review']; ?></p>
            <p class="review-meta">Posted by <?php print $review['first_name'] . ' ' . $review['last_name']; ?>
               on <?php print $review['review_creation_date']; ?></p>
        </div>

        <h2>Comments</h2>
        <div class="comments-section">
            <?php
            if ($comments_result->num_rows > 0) {
                while ($comment = $comments_result->fetch_assoc()) {
                    print '<div class="comment">';
                    print '<p class="comment-text">' . $comment['comment'] . '</p>';
                    print '<p class="comment-meta">Posted by ' . $comment['first_name'] . ' ' . $comment['last_name'] .
                          ' on ' . $comment['comment_creation_date'] . '</p>';
                    print '</div>';
                }
            } else {
                print '<p>No comments yet.</p>';
            }
            ?>
        </div>

        <?php if (isset($_SESSION['logged_in'])) { ?>
            <div class="comment-form">
                <h3>Add a Comment</h3>
                <form method="post" action="">
                    <textarea name="comment" required></textarea>
                    <button type="submit" name="submit_comment">Submit Comment</button>
                </form>
            </div>
        <?php } ?>

        <div>
        <a href="reviews.php">Reviews Page</a>
        <a href="admin.php">Admin Page</a>
        <?php if (!isset($_SESSION['logged_in'])): ?>
            <a href="login.php">Log In</a>
        <?php else: ?>
            <a href="logout.php">Log Out</a>
        <?php endif; ?>
    </div>
    </div>
</body>
</html>

<?php $mysqli->close(); ?>