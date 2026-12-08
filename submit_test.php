<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'] ?? 'Web';
    $user_id = $_SESSION['user_id'] ?? 1;
    $user_name = $_SESSION['username'] ?? 'Candidate';

    // Answer Logic
    $answer_keys = [
        "Java" => [2, 1, 1, 2, 3, 1, 2, 2, 1, 2, 1, 1, 2, 3, 1, 1, 1, 0, 2, 2],
        "DSA" => [1, 0, 2, 1, 1, 0, 1, 0, 0, 1, 1, 1, 1, 0, 1, 2, 0, 2, 0, 1],
        "Web" => [0, 2, 2, 1, 1, 2, 1, 0, 2, 1, 0, 2, 3, 1, 1, 2, 0, 1, 1, 0],
        "AIML" => [0, 0, 0, 0, 0, 1, 1, 0, 2, 0, 3, 1, 1, 1, 1, 0, 0, 0, 0, 0]
    ];

    $current_key = $answer_keys[$subject] ?? [];
    $score = 0;
    $total = count($current_key) > 0 ? count($current_key) : 20;

    for ($i = 0; $i < $total; $i++) {
        if (isset($_POST['q' . $i]) && $_POST['q' . $i] == $current_key[$i]) {
            $score++;
        }
    }

    $percent = $total > 0 ? ($score / $total) * 100 : 0;
    $status = ($percent >= 40) ? "Passed" : "Needs Review";
    $statusClass = ($percent >= 40) ? "status-pass" : "status-fail";
    $confetti = ($percent >= 70) ? true : false;
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Report | Quiz Portal</title>
        <link rel="stylesheet" href="style.css">
        <style>
            /* Base wrapper for animation orchestration */
            .wrapper {
                max-width: 900px;
                margin: 60px auto;
                position: relative;
                z-index: 10;
            }

            .dashboard {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-radius: 20px;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.15);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5), inset 0 0 10px rgba(255, 255, 255, 0.05);
                color: #fff;
            }

            .header {
                /* Header section animated gradient */
                background: linear-gradient(135deg, #8e2de2, #4a00e0, #00d2ff);
                background-size: 300% 300%;
                animation: shiftedGradient 8s ease infinite;
                color: white;
                padding: 30px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            }

            @keyframes shiftedGradient {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
                padding: 30px;
            }

            /* Stat Cards */
            .stat-card {
                background: rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.1);
                padding: 25px 20px;
                border-radius: 15px;
                text-align: center;
                transition: all 0.4s ease;
            }

            .stat-card:hover {
                transform: translateY(-8px);
            }

            .stat-card.neon-red:hover {
                box-shadow: 0 10px 20px rgba(255, 77, 77, 0.3);
                border-color: rgba(255, 77, 77, 0.6);
            }

            .stat-card.neon-yellow:hover {
                box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
                border-color: rgba(255, 215, 0, 0.6);
            }

            .stat-card.neon-green:hover {
                box-shadow: 0 10px 20px rgba(56, 239, 125, 0.3);
                border-color: rgba(56, 239, 125, 0.6);
            }

            .stat-card h3 {
                color: #d1b3ff;
                font-size: 1rem;
                margin: 0;
                font-weight: 500;
            }

            .stat-card p {
                font-size: 2rem;
                font-weight: bold;
                margin: 15px 0 0 0;
                color: #fff;
            }

            .analysis-box {
                padding: 0 30px 30px;
            }

            /* Progress Bar Animation */
            .progress-container {
                background: rgba(255, 255, 255, 0.1);
                height: 12px;
                border-radius: 10px;
                margin: 20px 0;
                overflow: hidden;
                box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.3);
            }

            .progress-bar {
                height: 100%;
                border-radius: 10px;
                background: linear-gradient(90deg, #11998e, #38ef7d);
                width: 0%;
                box-shadow: 0 0 10px rgba(56, 239, 125, 0.5);
                animation: fillProgress 1.5s ease-out forwards;
                animation-delay: 0.5s;
                /* sync with entrance */
            }

            @keyframes fillProgress {
                to {
                    width:
                        <?php echo $percent; ?>
                        %;
                }
            }

            /* Status Texts */
            .status-pass {
                color: #38ef7d !important;
                animation: glowGreen 2s infinite alternate;
            }

            .status-fail {
                color: #ff4d4d !important;
                animation: glowRed 2s infinite alternate;
            }

            @keyframes glowGreen {
                0% {
                    text-shadow: 0 0 5px rgba(56, 239, 125, 0.5);
                }

                100% {
                    text-shadow: 0 0 20px rgba(56, 239, 125, 1);
                }
            }

            @keyframes glowRed {
                0% {
                    text-shadow: 0 0 5px rgba(255, 77, 77, 0.5);
                }

                100% {
                    text-shadow: 0 0 20px rgba(255, 77, 77, 1);
                }
            }

            .btn-group {
                padding: 0 30px 30px;
                display: flex;
                gap: 15px;
            }

            .btn {
                padding: 15px 25px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                flex: 1;
                text-align: center;
                transition: all 0.3s ease;
                border: none;
                font-size: 1.1rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, #8e2de2, #4a00e0);
                color: white;
                box-shadow: 0 4px 15px rgba(142, 45, 226, 0.4);
            }

            .btn-primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(142, 45, 226, 0.6);
            }

            .btn-secondary {
                background: linear-gradient(135deg, #cacaca, #8e8e8e);
                color: #111;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }

            .btn-secondary:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            }

            /* Animation Staggering */
            .anim-item {
                opacity: 0;
                transform: translateY(30px);
                animation: slideUpFade 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            }

            .anim-d1 {
                animation-delay: 0.1s;
            }

            .anim-d2 {
                animation-delay: 0.25s;
            }

            .anim-d3 {
                animation-delay: 0.4s;
            }

            .anim-d4 {
                animation-delay: 0.55s;
            }

            @keyframes slideUpFade {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Confetti Container */
            .confetti-container {
                position: fixed;
                inset: 0;
                pointer-events: none;
                overflow: hidden;
                z-index: 100;
            }

            .confetti {
                position: absolute;
                width: 10px;
                height: 10px;
                opacity: 0;
                animation: fall 3s ease-out forwards;
            }

            @keyframes fall {
                0% {
                    transform: translateY(-100px) rotate(0deg);
                    opacity: 1;
                }

                100% {
                    transform: translateY(100vh) rotate(720deg);
                    opacity: 0;
                }
            }

            @media (max-width: 650px) {
                .grid {
                    grid-template-columns: 1fr;
                }

                .btn-group {
                    flex-direction: column;
                }
            }
        </style>
    </head>

    <body>

        <?php if ($confetti) { ?>
            <div class="confetti-container" id="confetti-container"></div>
            <script>
                const colors = ['#8e2de2', '#4a00e0', '#00d2ff', '#38ef7d', '#ffcc00', '#ff4d4d'];
                const container = document.getElementById('confetti-container');
                for (let i = 0; i < 75; i++) {
                    let conf = document.createElement('div');
                    conf.className = 'confetti';
                    conf.style.left = Math.random() * 100 + '%';
                    conf.style.background = colors[Math.floor(Math.random() * colors.length)];
                    conf.style.animationDelay = (Math.random() * 1.5) + 's';
                    conf.style.width = (Math.random() * 8 + 6) + 'px';
                    conf.style.height = (Math.random() * 8 + 6) + 'px';
                    container.appendChild(conf);
                }
            </script>
        <?php } ?>

        <div class="wrapper">
            <div class="dashboard anim-item">
                <div class="header">
                    <div>
                        <h2 style="margin:0; font-size:2rem;"><?php echo htmlspecialchars($subject); ?> Report</h2>
                        <span style="opacity: 0.8; font-size:1.1rem;">Candidate:
                            <?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div
                        style="background: rgba(255,255,255,0.2); padding: 10px 20px; border-radius: 10px; backdrop-filter: blur(5px); font-weight:600;">
                        <?php echo date("d M, Y"); ?>
                    </div>
                </div>

                <?php
                $neonHover = ($percent >= 70) ? 'neon-green' : (($percent >= 40) ? 'neon-yellow' : 'neon-red');
                ?>

                <div class="grid">
                    <div class="stat-card <?php echo $neonHover; ?> anim-item anim-d1">
                        <h3>Total Score</h3>
                        <p><?php echo $score; ?> / <?php echo $total; ?></p>
                    </div>
                    <div class="stat-card <?php echo $neonHover; ?> anim-item anim-d2">
                        <h3>Accuracy</h3>
                        <p><?php echo round($percent, 1); ?>%</p>
                    </div>
                    <div class="stat-card <?php echo $neonHover; ?> anim-item anim-d3">
                        <h3>Status</h3>
                        <p class="<?php echo $statusClass; ?>"><?php echo $status; ?></p>
                    </div>
                </div>

                <div class="analysis-box anim-item anim-d4">
                    <h3 style="color: #d1b3ff; font-weight:500; font-size:1.2rem; margin-top:0;">Fulfillment Score</h3>
                    <div class="progress-container">
                        <div class="progress-bar"></div>
                    </div>
                    <p style="color: #e0e0e0; line-height: 1.6; font-size:1.05rem;">
                        Based on your performance in <b style="color:white;"><?php echo htmlspecialchars($subject); ?></b>,
                        you have successfully met <?php echo round($percent, 1); ?>% of the evaluation criteria.
                        <?php echo ($percent >= 70 ? "Fantastic job! Your technical skills reflect strong proficiency. 🎉" : "Consider reviewing fundamental concepts before your next attempt to score higher. 💡"); ?>
                    </p>
                </div>

                <div class="btn-group anim-item anim-d4">
                    <a href="dashboard.php" class="btn btn-secondary">Retake Test</a>
                    <a href="logout.php" class="btn btn-primary">Logout & Exit</a>
                </div>
            </div>
        </div>

    </body>

    </html>
<?php
} else {
    header("Location: dashboard.php");
}
?>