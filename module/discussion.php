<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/discussion.css">
    <title>Movie Rating Website</title>
</head>

<body>
    <?php include 'index.php'; ?>

    <div class="content">
        <h1>Title of the Post</h1>
        <div class="details">
            Author | DateTime | Movie Title
        </div>
        <div class="post-content">
            This is the content of the post. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse nec urna id arcu interdum condimentum. Phasellus vulputate, eros in pharetra placerat, risus magna facilisis metus, sit amet fermentum elit leo non ligula.
        </div>
        <div class="actions">
            <!-- <?php if ($is_author) : ?>
                <div class="discussion-actions">
                    <a href="edit_discussion.php?id=<?php echo $discussion_id; ?>" class="btn">Edit Discussion</a>
                    <a href="delete_discussion.php?id=<?php echo $discussion_id; ?>" class="btn">Delete Discussion</a>
                </div>
            <?php endif; ?> -->
        </div>
    </div>

    <div class="comments-section">
        <h2>Comments</h2>
        <div class="comment">
            <textarea placeholder="Write a comment..."></textarea>
            <button>Submit</button>
        </div>
        <div class="comments-list">
            <div class="single-comment">
                <div class="comment-header">
                    <div class="user-info">
                        User1 | DateTime
                    </div>
                    <div class="comment-actions">
                        <a href="#">edit</a> | <a href="#">delete</a>
                    </div>
                </div>
                <p>This is a comment.</p>
            </div>
            <div class="single-comment">
                <div class="comment-header">
                    <div class="user-info">
                        User2 | DateTime
                    </div>
                    <div class="comment-actions">
                        <a href="#">edit</a> | <a href="#">delete</a>
                    </div>
                </div>
                <p>This is another comment.</p>
            </div>
            <!-- Add more comments here -->
        </div>
    </div>

</body>

</html>