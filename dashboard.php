<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | Quiz Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37), inset 0 0 10px rgba(255, 255, 255, 0.05);
            padding: 2.5rem 3rem;
            width: 600px;
            max-width: 90%;
            margin: 50px auto;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .nav-links {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-bottom: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #8e2de2;
            box-shadow: 0 0 10px rgba(142, 45, 226, 0.3);
            color: #fff;
        }

        h1 {
            background: linear-gradient(90deg, #8e2de2, #4a00e0, #8e2de2);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: gradientText 3s linear infinite;
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        @keyframes gradientText {
            to {
                background-position: 200% center;
            }
        }

        p {
            color: #ccc;
            margin-bottom: 25px;
        }

        select {
            width: 100%;
            padding: 15px;
            margin: 20px 0;
            background: rgba(0, 0, 0, 0.2);
            color: #fff;
            border: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px 8px 0 0;
            font-size: 16px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
            cursor: pointer;
            appearance: none;
            /* removes default browser arrow on many systems */
            -webkit-appearance: none;
        }

        select:focus {
            border-bottom: 2px solid #8e2de2;
            box-shadow: 0 6px 10px -6px #a470ef;
            background: rgba(0, 0, 0, 0.4);
        }

        select option {
            background: #1c1938;
            /* dark premium styling */
            color: #fff;
            padding: 15px;
        }

        .start-btn {
            background: linear-gradient(135deg, #8e2de2, #4a00e0);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(74, 0, 224, 0.4);
        }

        .start-btn:hover {
            animation: pulseBtn 1s infinite alternate;
            box-shadow: 0 8px 25px rgba(74, 0, 224, 0.6);
        }

        @keyframes pulseBtn {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.03);
            }
        }

        /* About Section Slide Transition utilizing max-height */
        .about-section {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            padding: 0 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            text-align: left;
            margin-top: 0;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
        }

        .about-section.show {
            max-height: 300px;
            /* large enough to contain the content */
            opacity: 1;
            padding: 20px;
            margin-top: 30px;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .about-section h3 {
            margin-top: 0;
            color: #d1b3ff;
        }

        .about-section p {
            margin-bottom: 0;
            color: #ddd;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <div class="nav-links">
            <a onclick="toggleAbout()">About Us</a>
            <a href="logout.php">Logout</a>
        </div>

        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Please select your domain to begin the assessment.</p>

        <form action="test.php" method="GET">
            <select name="subject" required>
                <option value="" disabled selected>-- Select Subject --</option>
                <option value="Java">Java Programming</option>
                <option value="DSA">Data Structures & Algorithms</option>
                <option value="Web">Web Development</option>
                <option value="AIML">Artificial Intelligence & Machine Learning</option>
            </select>
            <button type="submit" class="start-btn">Start Assessment</button>
        </form>

        <div id="aboutBox" class="about-section">
            <h3>About This Portal</h3>
            <p>This portal evaluates your technical skills. Complete the 20 questions to receive a performance analysis
                via email.</p>
        </div>
    </div>

    <script>
        function toggleAbout() {
            var x = document.getElementById("aboutBox");
            x.classList.toggle("show");
        }
    </script>
</body>

</html>