<?php
// Start the session 
session_start();

// Include the database connection
include_once('connection.php');

// Loading the HTML template
require './assests/content/static/template.php';

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch the latest notices from the database for the bottom bar section
$sql_bottom_bar = "SELECT subject, added_date FROM notice ORDER BY added_date DESC LIMIT 5";
$result_bottom_bar = $conn->query($sql_bottom_bar);

// Create an array to hold the notices for the bottom bar

if ($result_bottom_bar && $result_bottom_bar !== false && $result_bottom_bar->num_rows > 0) {
    // Fetch the data
    while ($row = $result_bottom_bar->fetch_assoc()) {
        $notices_bottom_bar[] = $row;
    }
}

// Initialize variables for user info and notices
$notices_notice_board = [];

// Check if the user is logged in and retrieve username
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Fetch course and batch number for the logged-in user
    $sql_user_info = "SELECT course, batch_number FROM login_tbl WHERE username = ?";
    $stmt_user_info = $conn->prepare($sql_user_info);
    if ($stmt_user_info) {
        $stmt_user_info->bind_param('s', $username);
        $stmt_user_info->execute();
        $result_user_info = $stmt_user_info->get_result();
        $user = $result_user_info->fetch_assoc();
        $stmt_user_info->close();

        if ($user) {
            $batch_number = $user['batch_number'];

            // Store batch number in session (optional)
            $_SESSION['batch_number'] = $batch_number;

            // Fetch notices for the user's batch number
            $sql_notices = "SELECT subject, added_date FROM `batch-notice` WHERE batch_number = ? ORDER BY added_date DESC LIMIT 5";
            $stmt_notices = $conn->prepare($sql_notices);
            if ($stmt_notices) {
                $stmt_notices->bind_param('s', $batch_number);
                $stmt_notices->execute();
                $result_notices = $stmt_notices->get_result();
                while ($row = $result_notices->fetch_assoc()) {
                    $notices_notice_board[] = $row;
                }
                $stmt_notices->close();
            } else {
                die("Error in SQL query: " . $conn->error);
            }
        } else {
            die("User not found.");
        }
    } else {
        die("Error in SQL query: " . $conn->error);
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-welcome.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Welcome Page</title>

    <!-- Upper Icon -->
    <link rel="icon" type="image/png" sizes="32x32" href="pics/favicon-32x32.png">
    
</head>
<body>

<!-- Animated welcome banner -->
<section class="hero-banner">
    <div class="hero-content">
        <h2 class="greeting">Hello, <span class="student-name"><?php echo htmlspecialchars($_SESSION['name'] ?? $_SESSION['username'] ?? 'Student'); ?></span></h2>
        <h3 class="typed-line"> <span id="typed"></span><span class="cursor">|</span></h3>
        <p class="hero-sub">Manage your courses, assignments and monitor your progress from one place.</p>
    </div>
</section>

<!-- Prominent animated welcome heading -->
<section class="welcome-heading-wrap">
    <h1 id="welcome-heading">Welcome to Student Portal</h1>
</section>

<style>
/* Welcome heading animation */
#welcome-heading {
    text-align: center;
    font-size: 40px;
    margin: 18px 0 8px 0;
    letter-spacing: 1px;
    color: #0b3a66;
    font-weight: 800;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 600ms ease, transform 600ms ease;
}
.welcome-heading-wrap.visible #welcome-heading {
    opacity: 1;
    transform: translateY(0);
}

/* simple per-letter pop animation */
.welcome-letter { display: inline-block; transform: translateY(8px); opacity: 0; }
.welcome-letter.pop { transform: translateY(0); opacity: 1; transition: transform 280ms cubic-bezier(.2,.8,.2,1), opacity 280ms; }

@media (max-width:600px) { #welcome-heading { font-size: 26px; } }
</style>

<script>
// Animate the welcome heading: split into letters and pop them sequentially
(function() {
    const heading = document.getElementById('welcome-heading');
    if (!heading) return;
    const text = heading.textContent.trim();
    heading.textContent = '';
    const frag = document.createDocumentFragment();
    for (let i = 0; i < text.length; i++) {
        const ch = text[i];
        const span = document.createElement('span');
        span.className = 'welcome-letter';
        span.textContent = ch === ' ' ? '\u00A0' : ch;
        frag.appendChild(span);
    }
    heading.appendChild(frag);

    // reveal wrapper then animate letters
    const wrap = document.querySelector('.welcome-heading-wrap');
    setTimeout(() => { wrap.classList.add('visible');
        const letters = heading.querySelectorAll('.welcome-letter');
        letters.forEach((el, idx) => {
            setTimeout(() => el.classList.add('pop'), idx * 40);
        });
    }, 250);
})();
</script>

<style>
/* Hero banner styles */
.hero-banner { background: linear-gradient(90deg, rgba(0,123,255,0.06), rgba(40,167,69,0.03)); padding: 36px 0; margin-top: 18px; border-radius: 8px; }
.hero-content { text-align: center; max-width: 960px; margin: 0 auto; }
.greeting { font-size: 28px; margin: 0 0 6px 0; color: #0b2940; }
.student-name { font-weight: 700; color: #1a73e8; }
.typed-line { font-size: 20px; margin: 0; color: #333; min-height: 28px; }
.cursor { display: inline-block; margin-left: 4px; opacity: 1; animation: blink 1s infinite; }
@keyframes blink { 50% { opacity: 0; } }
.hero-sub { color: #444; margin-top: 8px; }

/* small responsive tweaks */
@media (max-width: 600px) {
    .greeting { font-size: 20px; }
    .typed-line { font-size: 16px; }
}
</style>

<script>
// Simple typing loop for the hero banner
(function() {
    const items = ['View assignments', 'Submit work', 'Check grades', 'Join classes', 'Download materials'];
    const el = document.getElementById('typed');
    const cursor = document.querySelector('.cursor');
    let idx = 0, char = 0, forward = true;

    function type() {
        const current = items[idx];
        if (forward) {
            el.textContent = current.slice(0, ++char);
            if (char === current.length) { forward = false; setTimeout(type, 900); return; }
        } else {
            el.textContent = current.slice(0, --char);
            if (char === 0) { forward = true; idx = (idx + 1) % items.length; }
        }
        setTimeout(type, forward ? 80 : 30);
    }
    document.addEventListener('DOMContentLoaded', function() { if (el) type(); });
})();
</script>

<!-- Main pic of welcome page -->
<div class="main-pic">
        <img class="logo" src="./pics/L3.png" alt="Logo">
</div>

<!-- Bottom Bar Text -->
<div class="bottom-bar">
    <div class="text">
        <p>
            <marquee behavior="scroll" direction="left">
                <?php if (!empty($notices_bottom_bar)): ?>
                    <?php foreach ($notices_bottom_bar as $index => $notice): ?>
                        <?php echo htmlspecialchars($notice['subject']); ?>
                        <?php if ($index < count($notices_bottom_bar) - 1): ?>
                            <?php echo " | "; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                
                    <!-- No notices available. &nbsp;&nbsp;&nbsp;<span style="color: red;">Please Check the Notice Board</span> -->
                <?php endif; ?>
            </marquee>
        </p>
    </div>
</div>

<!-- Add a floating button to the top-right corner -->
<button class="notice-btn" id="notice-btn"><i class='bx bxs-bell-ring'></i></button>

<!-- Notice Board Section -->
<div class="notice-board" id="notice-board">
    <h2>Notice Board</h2>
    <?php if (!empty($notices_notice_board)): ?>
        <?php foreach ($notices_notice_board as $notice): ?>
            <?php
                // Check if the notice was added in the last 24 hours
                $addedTime = strtotime($notice['added_date']);
                $currentTime = time();
                $twentyFourHoursAgo = $currentTime - (24 * 60 * 60);
                $isRecent = $addedTime >= $twentyFourHoursAgo;

                // Format the date
                $formattedDate = date("d M Y", $addedTime);
            ?>
            <div class="notice <?php echo $isRecent ? 'recent' : ''; ?>">
                <p><?php echo htmlspecialchars($notice['subject']); ?></p>
                <small><?php echo $formattedDate; ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No notices available for your batch.</p>
    <?php endif; ?>
</div>

<script>
    const noticeBtn = document.getElementById('notice-btn');
    const noticeBoard = document.getElementById('notice-board');

    noticeBtn.addEventListener('click', () => {
        noticeBoard.classList.toggle('show');
    });
</script>
</body>
</html>
