<?php

    require_once __DIR__ . '/../../authorization/helper.php';
    require_once __DIR__ . '/../../authorization/auth.php';

    
    // Check if the user is logged in
    requireLogin();

    // Get the currently logged-in user
    $user = currentUser();

    $title = "";
    $content = "";
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Get form information
        $title = trim($_POST["title"] ?? "");
        $content = trim($_POST["content"] ?? "");

        // Make sure post content is not empty
        if ($content === "") {
            $error = "Post content is required.";
        }

        // Only continue if there are no errors
        if ($error === "") {

            $image_path = null;

            // Check if an image was uploaded
            if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                    $error = "There was an error uploading your image.";
                } else {

                    // Check image file size (5 MB maximum)
                    if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                        $error = "Image must be smaller than 5 MB.";
                    } else {

                        // Check that the uploaded file is an actual image
                        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
                        $mimeType = finfo_file($fileInfo, $_FILES["image"]["tmp_name"]);
                        finfo_close($fileInfo);

                        $allowedTypes = [
                            "image/jpeg" => "jpg",
                            "image/png" => "png",
                            "image/gif" => "gif",
                            "image/webp" => "webp"
                        ];

                        if (!isset($allowedTypes[$mimeType])) {
                            $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
                        } else {

                            // Create a unique image filename
                            $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mimeType];

                            $uploadDirectory = __DIR__ . "/../../uploads/posts/";

                            // Make sure the upload folder exists
                            if (!is_dir($uploadDirectory)) {
                                mkdir($uploadDirectory, 0755, true);
                            }

                            // Move the uploaded image into the folder
                            if (move_uploaded_file(
                                $_FILES["image"]["tmp_name"],
                                $uploadDirectory . $fileName
                            )) {
                                $image_path = "uploads/posts/" . $fileName;
                            } else {
                                $error = "Could not save the uploaded image.";
                            }
                        }
                    }
                }
            }

            // Save post to database
            if ($error === "") {

                $conn = connectDB();

                $query = "INSERT INTO posts (user_id, title, content, image_path)
                          VALUES (?, ?, ?, ?)";

                $stmt = $conn->prepare($query);

                $stmt->execute([
                    $user['id'],
                    $title === "" ? null : $title,
                    $content,
                    $image_path
                ]);

                // Return user to their feed after creating the post
                header("Location: ../feed/feed.php");
                exit;
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Create Post</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="createPost.css?v=2">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>
    
    <main class="create-post-page">
        
        <section class="create-post" aria-labelledby="create-post-prompt">
        
            <h2 id="create-post-prompt">What's on your mind, <?= htmlspecialchars($user['username']) ?>?</h2>
            <h4>Craft a new Post for your Bog</h4>            

            <form method="post" enctype="multipart/form-data" class="create-post-form">

                <textarea
                    id="content"
                    name="content"
                    class="form-textarea"
                    placeholder="Write your thoughts here..."
                    required
                ><?= htmlspecialchars($content) ?></textarea>

                <div class="file-upload">
                    <label for="image">Upload Image (Optional):</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/gif,image/webp"
                    >
                </div>

                <?php if ($error !== ""): ?>
                    <p class="create-post-error" role="alert"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <button type="submit" class="btn">Post</button>

            </form>
        </section>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>
