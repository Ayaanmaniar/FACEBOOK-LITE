<?php
session_start();

// Initialize arrays if not set
if (!isset($_SESSION['posts'])) $_SESSION['posts'] = [];
if (!isset($_SESSION['messages'])) $_SESSION['messages'] = [
    ['sender' => 'Ali', 'avatar' => 'https://i.pinimg.com/236x/67/83/70/6783702be20ee2ba7baf3319ae634ce2.jpg', 'text' => 'Hey Ayaan Maniar, how are you?'],
    ['sender' => 'Ayaan Maniar', 'avatar' => 'ayaanmaniar.jpg', 'text' => 'I’m good Ali! What\'s up?']
];

// Handle new post
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['caption']) && isset($_FILES['image'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $imgName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, $imgName);

    $_SESSION['posts'][] = [
        'name' => $name,
        'caption' => $caption,
        'image' => $imgName,
        'likes' => 0,
        'comments' => 0,
        'shares' => 0
    ];
}

// Handle like/comment/share
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['posts'][$id][$_GET['action']])) {
        $_SESSION['posts'][$id][$_GET['action']]++;
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle sending a DM
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $_SESSION['messages'][] = [
        'sender' => 'Ayaan Maniar',
        'avatar' => 'ayaanmaniar.jpg',
        'text' => htmlspecialchars($_POST['message'])
    ];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FACEBOOK LITE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            line-height: 1.6;
            color: #333;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }



        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .upload-box, .post, .dm-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .upload-box::before, .post::before, .dm-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px 20px 0 0;
        }

        .upload-box:hover, .post:hover, .dm-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .upload-box h3 {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }

        .upload-box input, .upload-box textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .upload-box input:focus, .upload-box textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .upload-box textarea {
            resize: vertical;
            min-height: 100px;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            opacity: 0;
            position: absolute;
            z-index: -1;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem;
            border: 2px dashed #e1e5e9;
            border-radius: 12px;
            background: rgba(102, 126, 234, 0.05);
            color: #667eea;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .post-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .post-header img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
            border: 3px solid #667eea;
            object-fit: cover;
        }

        .post-author {
            flex: 1;
        }

        .post-author strong {
            font-size: 1.1rem;
            color: #333;
            display: block;
        }

        .post-time {
            color: #888;
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        .post-content {
            margin-bottom: 1.5rem;
            font-size: 1.05rem;
            line-height: 1.6;
            color: #444;
        }

        .post img.post-img {
            width: 100%;
            height: auto;
            border-radius: 16px;
            margin: 1rem 0;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .post img.post-img:hover {
            transform: scale(1.02);
        }

        .actions {
            display: flex;
            gap: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e1e5e9;
        }

        .actions a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            text-decoration: none;
            font-weight: 500;
            padding: 0.7rem 1.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: rgba(102, 126, 234, 0.05);
        }

        .actions a:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .dm-box h3 {
            color: #333;
            margin-bottom: 2rem;
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .messages-container {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 1.5rem;
            padding-right: 1rem;
        }

        .messages-container::-webkit-scrollbar {
            width: 6px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: #f1f3f4;
            border-radius: 3px;
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 3px;
        }

        .dm-message {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dm-message img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 1rem;
            border: 2px solid #667eea;
            object-fit: cover;
        }

        .message-content {
            flex: 1;
        }

        .message-sender {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.3rem;
        }

        .dm-text {
            background: linear-gradient(135deg, #f8f9ff, #e8ecff);
            padding: 1rem 1.2rem;
            border-radius: 18px;
            color: #444;
            position: relative;
            max-width: 80%;
            word-wrap: break-word;
        }

        .dm-text::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border: 8px solid transparent;
            border-right-color: #f8f9ff;
        }

        .dm-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .dm-form input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 25px;
            font-size: 1rem;
            background: white;
            transition: all 0.3s ease;
        }

        .dm-form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .dm-form button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dm-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #888;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ccc;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 0.5rem;
            }

            .upload-box, .post, .dm-box {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .actions {
                flex-direction: column;
                gap: 1rem;
            }

            .actions a {
                justify-content: center;
            }

            .header-content {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-share-alt"></i> FACEBOOK LITE
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Upload form -->
        <div class="upload-box">
            <h3><i class="fas fa-pen"></i> Create a Post</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Your Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name..." required>
                </div>
                
                <div class="form-group">
                    <label for="caption"><i class="fas fa-comment"></i> What's on your mind?</label>
                    <textarea id="caption" name="caption" placeholder="Share your thoughts..." required></textarea>
                </div>
                
                <div class="form-group">
                    <div class="file-input-wrapper">
                        <input type="file" id="image" name="image" required>
                        <label for="image" class="file-input-label">
                            <i class="fas fa-image"></i> Choose Image
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-share"></i> Share Post
                </button>
            </form>
        </div>

        <!-- POSTS -->
        <?php if (!empty($_SESSION['posts'])): ?>
            <?php foreach (array_reverse($_SESSION['posts'], true) as $id => $post): ?>
                <div class="post">
                    <div class="post-header">
                        <?php if ($post['name'] == 'Ayaan Maniar'): ?>
                            <img src="ayaanmaniar.jpg" alt="Ayaan Maniar">
                        <?php elseif ($post['name'] == 'Ali'): ?>
                            <img src="ayaanmaniar.jpg" alt="Ali">
                        <?php else: ?>
                            <img src="ayaanmaniar.jpg" alt="<?php echo htmlspecialchars($post['name']); ?>">
                        <?php endif; ?>
                        <div class="post-author">
                            <strong><?php echo htmlspecialchars($post['name']); ?></strong>
                            <div class="post-time">
                                <i class="far fa-clock"></i> Just now
                            </div>
                        </div>
                    </div>
                    <div class="post-content"><?php echo htmlspecialchars($post['caption']); ?></div>
                    <img src="<?php echo $post['image']; ?>" class="post-img" alt="Post image">
                    <div class="actions">
                        <a href="?action=likes&id=<?php echo $id; ?>">
                            <i class="fas fa-thumbs-up"></i> Like (<?php echo $post['likes']; ?>)
                        </a>
                        <a href="?action=comments&id=<?php echo $id; ?>">
                            <i class="fas fa-comment"></i> Comment (<?php echo $post['comments']; ?>)
                        </a>
                        <a href="?action=shares&id=<?php echo $id; ?>">
                            <i class="fas fa-share"></i> Share (<?php echo $post['shares']; ?>)
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="post empty-state">
                <i class="fas fa-images"></i>
                <h3>No posts yet</h3>
                <p>Be the first to share something amazing!</p>
            </div>
        <?php endif; ?>

        <!-- DM Section -->
        <div class="dm-box">
            <h3><i class="fas fa-comments"></i> Messages</h3>
            <div class="messages-container">
                <?php foreach ($_SESSION['messages'] as $msg): ?>
                    <div class="dm-message">
                        <img src="<?php echo $msg['avatar']; ?>" alt="Avatar">
                        <div class="message-content">
                            <div class="message-sender"><?php echo htmlspecialchars($msg['sender']); ?></div>
                            <div class="dm-text"><?php echo htmlspecialchars($msg['text']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Message form -->
            <form class="dm-form" method="post">
                <input type="text" name="message" placeholder="Type your message..." required>
                <button type="submit">
                    <i class="fas fa-paper-plane"></i> Send
                </button>
            </form>
        </div>
    </div>
</body>
</html>