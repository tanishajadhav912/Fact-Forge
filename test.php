
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$subject = $_GET['subject'] ?? 'Web';

$allowedSubjects = ['Java', 'DSA', 'Web', 'AIML'];

if (!in_array($subject, $allowedSubjects, true)) {
    $subject = 'Web';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($subject); ?> Test - FactForge</title>

    <link rel="stylesheet" href="style.css">

    <style>
        /* Page layout and scrolling */
        html {
            min-height: 100%;
            height: auto;
            overflow-x: hidden;
            overflow-y: auto;
        }

        body {
            display: block !important;
            min-height: 100vh;
            height: auto !important;
            padding: 20px 15px;
            overflow-x: hidden !important;
            overflow-y: auto !important;
        }

        /* Timer */
        .timer-box {
            position: fixed;
            top: 20px;
            right: 20px;

            background: rgba(0, 0, 0, 0.6);
            color: white;

            padding: 12px 25px;
            border-radius: 50px;

            font-weight: bold;
            font-size: 1.2rem;

            z-index: 1000;
            border: 1px solid rgba(255, 255, 255, 0.2);

            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .timer-box.danger {
            background: rgba(217, 83, 79, 0.9);
            border-color: #ff9999;
            animation: pulseRed 1s infinite alternate;
        }

        @keyframes pulseRed {
            0% {
                box-shadow: 0 0 10px rgba(217, 83, 79, 0.5);
                transform: scale(1);
            }

            100% {
                box-shadow: 0 0 25px rgba(217, 83, 79, 1);
                transform: scale(1.05);
            }
        }

        /* Main quiz container */
        .quiz-container {
            background: rgba(255, 255, 255, 0.05);

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;

            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.37),
                inset 0 0 10px rgba(255, 255, 255, 0.05);

            padding: 2.5rem 3rem;

            width: 800px;
            max-width: 95%;

            margin: 60px auto 30px;

            color: #fff;

            position: relative;
            z-index: 10;

            height: auto;
            min-height: 0;
            overflow: visible;
        }

        /* Header */
        .quiz-header {
            text-align: center;
        }

        .quiz-header h1 {
            background: linear-gradient(90deg, #8e2de2, #4a00e0, #8e2de2);
            background-size: 200% auto;

            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;

            margin-bottom: 5px;
            font-size: 2.2rem;
        }

        hr {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .progress-indicator {
            text-align: center;
            color: #d1b3ff;
            font-weight: 500;
            margin-bottom: 25px;
            font-size: 1.1rem;
        }

        /* Questions */
        #questions-list {
            display: block;
            width: 100%;
            height: auto;
            overflow: visible;
        }

        .question-block {
            display: block;

            border-bottom: 1px solid rgba(255, 255, 255, 0.1);

            padding: 25px 0;
            margin: 0;

            height: auto;
            overflow: visible;

            opacity: 0;
            transform: translateY(20px);

            animation: fadeUp 0.6s forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .question-text {
            font-size: 1.15rem;
            font-weight: 600;

            display: block;
            margin-bottom: 20px;

            color: #f0f0f0;
            line-height: 1.6;
        }

        /* Answer options */
        .option-row {
            display: flex;
            align-items: center;

            width: 100%;

            background: rgba(0, 0, 0, 0.2);

            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 4px solid transparent;

            padding: 15px 20px;
            margin: 10px 0;

            border-radius: 8px;
            cursor: pointer;

            transition: all 0.3s ease;
        }

        .option-row:hover {
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #8e2de2;
            transform: translateX(5px);
        }

        /* Radio button styling */
        .option-row input[type="radio"] {
            appearance: auto;
            -webkit-appearance: radio;

            flex: 0 0 auto;

            width: 16px !important;
            height: 16px !important;

            padding: 0 !important;
            margin: 0 15px 0 0 !important;

            border: none !important;
            box-shadow: none !important;

            background: transparent;
            accent-color: #8e2de2;

            cursor: pointer;
        }

        .option-text {
            display: inline-block;
            color: #fff;
            line-height: 1.6;
        }

        /* Selected answer */
        .option-row.selected {
            background: rgba(142, 45, 226, 0.15);

            border-color: rgba(142, 45, 226, 0.5);
            border-left: 4px solid #8e2de2;

            box-shadow: 0 0 15px rgba(142, 45, 226, 0.3);
        }

        /* Submit button */
        .submit-btn {
            display: block;

            width: 100%;
            padding: 16px;

            background: linear-gradient(135deg, #11998e, #38ef7d);

            color: white;
            border: none;
            border-radius: 8px;

            font-size: 1.2rem;
            font-weight: 600;

            cursor: pointer;
            margin-top: 40px;

            transition: all 0.3s ease;

            box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
        }

        .submit-btn:hover {
            box-shadow: 0 8px 25px rgba(56, 239, 125, 0.6);
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: scale(0.98);
        }

        /* Mobile responsiveness */
        @media (max-width: 600px) {

            body {
                padding: 15px 10px;
            }

            .quiz-container {
                width: 100%;
                max-width: 100%;

                padding: 1.5rem 1rem;

                margin: 65px auto 20px;
            }

            .quiz-header h1 {
                font-size: 1.6rem;
            }

            .timer-box {
                top: 10px;
                right: 10px;

                padding: 8px 15px;
                font-size: 1rem;
            }

            .option-row {
                padding: 12px 10px;
            }

            .question-text {
                font-size: 1rem;
            }

            .submit-btn {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>

    <!-- Timer -->
    <div class="timer-box" id="timer">15:00</div>

    <!-- Quiz container -->
    <div class="quiz-container">

        <div class="quiz-header">
            <h1>
                <?php echo htmlspecialchars($subject); ?> Assessment
            </h1>

            <div class="progress-indicator">
                Answered:
                <span id="answeredCount">0</span> of 20
            </div>
        </div>

        <hr>

        <form id="quizForm" action="submit_test.php" method="POST">

            <input
                type="hidden"
                name="subject"
                value="<?php echo htmlspecialchars($subject); ?>"
            >

            <div id="questions-list"></div>

            <button type="submit" class="submit-btn">
                Submit Test
            </button>

        </form>
    </div>

    <script>

        /* ==================================
           ASSESSMENT QUESTIONS
        ================================== */

        const allData = {

            "Java": [
                { q: "Which of these is not a primitive data type?", options: ["int", "boolean", "String", "char"], correct: 2 },
                { q: "What is the default value of an Object variable?", options: ["0", "null", "undefined", "false"], correct: 1 },
                { q: "Which keyword is used to inherit a class?", options: ["implements", "extends", "inherits", "import"], correct: 1 },
                { q: "Which method is the entry point for a Java program?", options: ["start()", "init()", "main()", "run()"], correct: 2 },
                { q: "Which of these is used to handle exceptions?", options: ["try-catch", "throw", "throws", "All of the above"], correct: 3 },
                { q: "What is the size of double in Java?", options: ["4 bytes", "8 bytes", "16 bytes", "2 bytes"], correct: 1 },
                { q: "Which access modifier makes a member visible only within its own class?", options: ["public", "protected", "private", "default"], correct: 2 },
                { q: "Which of these is not a Java feature?", options: ["Dynamic", "Architecture Neutral", "Use of pointers", "Object-oriented"], correct: 2 },
                { q: "JVM stands for?", options: ["Java Very Machine", "Java Virtual Machine", "Just Virtual Machine", "Java Vending Machine"], correct: 1 },
                { q: "What is the extension of compiled Java classes?", options: [".txt", ".js", ".class", ".java"], correct: 2 },
                { q: "Which keyword is used for accessing the features of a package?", options: ["package", "import", "extends", "export"], correct: 1 },
                { q: "What is an interface in Java?", options: ["A type of class", "A blueprint of a class", "A method", "A variable"], correct: 1 },
                { q: "Which of these is a reserved word in Java?", options: ["main", "system", "default", "out"], correct: 2 },
                { q: "What is the use of 'final' keyword?", options: ["To prevent inheritance", "To prevent overriding", "To make a constant", "All of the above"], correct: 3 },
                { q: "Which class is the superclass of every class in Java?", options: ["String", "Object", "Main", "System"], correct: 1 },
                { q: "What is used to compile Java code?", options: ["jvm", "javac", "java", "javadoc"], correct: 1 },
                { q: "Which collection allows unique elements only?", options: ["List", "Set", "Map", "Vector"], correct: 1 },
                { q: "What is polymorphism?", options: ["Many forms", "Single form", "No form", "Static form"], correct: 0 },
                { q: "Which package contains the Random class?", options: ["java.io", "java.lang", "java.util", "java.net"], correct: 2 },
                { q: "Constructor return type is?", options: ["int", "void", "None", "float"], correct: 2 }
            ],

            "DSA": [
                { q: "Which data structure uses LIFO?", options: ["Queue", "Stack", "Linked List", "Array"], correct: 1 },
                { q: "Time complexity of searching in a Hash Table (Average)?", options: ["O(1)", "O(n)", "O(log n)", "O(n^2)"], correct: 0 },
                { q: "Which sorting algorithm is usually the fastest?", options: ["Bubble Sort", "Insertion Sort", "Quick Sort", "Selection Sort"], correct: 2 },
                { q: "Which DS is used for BFS of a graph?", options: ["Stack", "Queue", "Heap", "Tree"], correct: 1 },
                { q: "The worst case complexity of QuickSort is?", options: ["O(n log n)", "O(n^2)", "O(n)", "O(1)"], correct: 1 },
                { q: "Binary search works on?", options: ["Sorted array", "Unsorted array", "Linked List", "Graph"], correct: 0 },
                { q: "Which DS is used to implement recursion?", options: ["Queue", "Stack", "Array", "Tree"], correct: 1 },
                { q: "Postorder traversal is?", options: ["Left-Right-Root", "Root-Left-Right", "Left-Root-Right", "Right-Left-Root"], correct: 0 },
                { q: "A graph with no cycles is a?", options: ["Tree", "Clique", "Path", "Grid"], correct: 0 },
                { q: "What is the height of an empty tree?", options: ["0", "-1", "1", "undefined"], correct: 1 },
                { q: "Which DS is used for Undo/Redo?", options: ["Queue", "Stack", "Array", "Linked List"], correct: 1 },
                { q: "Number of edges in a complete graph with n nodes?", options: ["n", "n(n-1)/2", "n^2", "n-1"], correct: 1 },
                { q: "Priority Queue is usually implemented using?", options: ["Stack", "Heap", "Array", "Queue"], correct: 1 },
                { q: "Circular queue solves?", options: ["Memory wastage", "Complexity", "Slow speed", "Overflow"], correct: 0 },
                { q: "Which DS is best for dynamic memory allocation?", options: ["Array", "Linked List", "Stack", "Heap"], correct: 1 },
                { q: "What is the time complexity of Merge Sort?", options: ["O(n)", "O(n^2)", "O(n log n)", "O(log n)"], correct: 2 },
                { q: "A node with no children is a?", options: ["Leaf", "Root", "Parent", "Branch"], correct: 0 },
                { q: "Which is a linear data structure?", options: ["Tree", "Graph", "Array", "Heap"], correct: 2 },
                { q: "In-order traversal of a BST gives?", options: ["Sorted order", "Random order", "Reverse order", "Root first"], correct: 0 },
                { q: "Minimum spanning tree algorithm?", options: ["Dijkstra", "Kruskal", "BFS", "DFS"], correct: 1 }
            ],

            "Web": [
                { q: "What does HTML stand for?", options: ["Hyper Text Markup Language", "High Tech Machine Learning", "Hyper Tool Multi Language"], correct: 0 },
                { q: "Which property is used to change background color in CSS?", options: ["color", "bgcolor", "background-color"], correct: 2 },
                { q: "Inside which HTML element do we put JavaScript?", options: ["<js>", "<scripting>", "<script>"], correct: 2 },
                { q: "What is the correct HTML for adding a background color?", options: ["<body bg='yellow'>", "<body style='background-color:yellow;'>", "<background>yellow</background>"], correct: 1 },
                { q: "Which HTML element is used to specify a footer for a section?", options: ["<bottom>", "<footer>", "<section>"], correct: 1 },
                { q: "Which CSS property controls the text size?", options: ["font-style", "text-size", "font-size", "text-style"], correct: 2 },
                { q: "How do you call a function named 'myFunction'?", options: ["call myFunction()", "myFunction()", "call function myFunction", "execute myFunction"], correct: 1 },
                { q: "Which HTML attribute specifies alternate text for an image?", options: ["alt", "title", "src", "longdesc"], correct: 0 },
                { q: "Which is the correct CSS syntax?", options: ["body:color=black;", "{body;color:black;}", "body {color: black;}", "body:color:black;"], correct: 2 },
                { q: "How do you add a comment in JavaScript?", options: ["", "// comment", "' comment", "/* comment */"], correct: 1 },
                { q: "Which HTML element is used for the largest heading?", options: ["<h1>", "<h6>", "<heading>", "<head>"], correct: 0 },
                { q: "How can you make a numbered list?", options: ["<ul>", "<list>", "<ol>", "<dl>"], correct: 2 },
                { q: "What is the default value of the position property?", options: ["relative", "fixed", "absolute", "static"], correct: 3 },
                { q: "Which property is used to change the font of an element?", options: ["font-style", "font-family", "font-weight", "font-size"], correct: 1 },
                { q: "How do you select an element with id 'demo'?", options: [".demo", "#demo", "demo", "*demo"], correct: 1 },
                { q: "Which event occurs when the user clicks on an HTML element?", options: ["onchange", "onmouseclick", "onclick", "onmouseover"], correct: 2 },
                { q: "Which tag is used to create a hyperlink?", options: ["<a>", "<img>", "<link>", "<href>"], correct: 0 },
                { q: "What is the correct way to write a JavaScript array?", options: ["var colors = 1 = ('red'), 2 = ('green')", "var colors = ['red', 'green', 'blue']", "var colors = 'red', 'green', 'blue'", "var colors = (1:'red', 2:'green')"], correct: 1 },
                { q: "Which property is used to change the left margin of an element?", options: ["padding-left", "margin-left", "indent", "spacing"], correct: 1 },
                { q: "Is JavaScript case-sensitive?", options: ["Yes", "No"], correct: 0 }
            ],

            "AIML": [
                { q: "What is Artificial Intelligence?", options: ["Making machines intelligent", "Programming a computer", "Playing games", "Robot parts"], correct: 0 },
                { q: "Which language is most used in AI?", options: ["Python", "Java", "C#", "PHP"], correct: 0 },
                { q: "What is Machine Learning?", options: ["Learning without explicit programming", "Hardware repair", "Internet speed", "Database management"], correct: 0 },
                { q: "Supervised learning requires?", options: ["Labeled data", "Unlabeled data", "No data", "Random data"], correct: 0 },
                { q: "Unsupervised learning example?", options: ["Clustering", "Classification", "Regression", "Ranking"], correct: 0 },
                { q: "What is a Neural Network?", options: ["A computer network", "Brain-inspired algorithm", "A type of virus", "Storage device"], correct: 1 },
                { q: "What is 'Overfitting'?", options: ["Perfect model", "Model fits noise too well", "Under-training", "Hardware error"], correct: 1 },
                { q: "NLP stands for?", options: ["Natural Language Processing", "Normal Logic Programming", "Neural List Path", "New Language Part"], correct: 0 },
                { q: "Which algorithm is used for classification?", options: ["Linear Regression", "K-Means", "Decision Tree", "Apriori"], correct: 2 },
                { q: "What is 'Big Data'?", options: ["High volume/velocity data", "A large hard drive", "Slow internet", "A type of software"], correct: 0 },
                { q: "Deep Learning is a subset of?", options: ["AI", "Machine Learning", "Data Science", "All of the above"], correct: 3 },
                { q: "Which tool is popular for Deep Learning?", options: ["Excel", "TensorFlow", "PowerPoint", "Word"], correct: 1 },
                { q: "What is 'Turing Test'?", options: ["Hardware test", "Test for machine intelligence", "Math test", "Speed test"], correct: 1 },
                { q: "What is a 'Perceptron'?", options: ["A robot", "A single layer neural network", "A math formula", "A storage unit"], correct: 1 },
                { q: "What is 'Bias' in ML?", options: ["Error in data", "Simplifying assumptions", "Model accuracy", "Speed"], correct: 1 },
                { q: "Reinforcement Learning is based on?", options: ["Rewards/Punishments", "Labels", "Clustering", "Manual entry"], correct: 0 },
                { q: "What is 'Computer Vision'?", options: ["Seeing through machines", "Reading text", "Fixing monitors", "Watching TV"], correct: 0 },
                { q: "Which is a clustering algorithm?", options: ["K-Means", "SVM", "Random Forest", "Naive Bayes"], correct: 0 },
                { q: "What is an 'Epoch'?", options: ["One pass over training data", "A long time", "An error code", "A small dataset"], correct: 0 },
                { q: "Which AI part deals with uncertainty?", options: ["Fuzzy Logic", "Loops", "Variables", "Arrays"], correct: 0 }
            ]
        };


        /* ==================================
           DISPLAY QUESTIONS
        ================================== */

        const currentSubject = <?php echo json_encode($subject); ?>;

        const questions = allData[currentSubject] || allData["Web"];

        const list = document.getElementById('questions-list');

        const answeredCountSpan = document.getElementById('answeredCount');

        const answeredQuestions = new Set();

        window.selectOption = function (qIndex, oIndex, totalOptions) {

            for (let i = 0; i < totalOptions; i++) {

                const optRow = document.getElementById(`row-${qIndex}-${i}`);

                if (optRow) {
                    optRow.classList.remove('selected');
                }
            }

            document.getElementById(`row-${qIndex}-${oIndex}`).classList.add('selected');

            answeredQuestions.add(qIndex);

            answeredCountSpan.innerText = answeredQuestions.size;
        };


        /* ==================================
           CREATE QUESTION ELEMENTS
        ================================== */

        questions.forEach((item, index) => {

            const qDiv = document.createElement('div');

            qDiv.className = 'question-block';

            qDiv.style.animationDelay = `${index * 0.1}s`;

            const escapedQ = item.q
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;");

            let html = `
                <span class="question-text">
                    Q${index + 1}: ${escapedQ}
                </span>
            `;

            item.options.forEach((opt, i) => {

                const escapedOpt = opt
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");

                html += `
                    <label class="option-row" id="row-${index}-${i}">

                        <input
                            type="radio"
                            name="q${index}"
                            value="${i}"
                            required
                            onchange="selectOption(${index}, ${i}, ${item.options.length})"
                        >

                        <span class="option-text">
                            ${escapedOpt}
                        </span>

                    </label>
                `;
            });

            qDiv.innerHTML = html;

            list.appendChild(qDiv);
        });


        /* ==================================
           TIMER - 15 MINUTES
        ================================== */

        let time = 900;

        const timerDiv = document.getElementById('timer');

        const quizForm = document.getElementById('quizForm');

        let timerInterval;

        timerInterval = setInterval(() => {

            let m = Math.floor(time / 60);

            let s = time % 60;

            timerDiv.innerHTML =
                `${m}:${s < 10 ? '0' : ''}${s}`;

            if (time <= 300) {
                timerDiv.classList.add('danger');
            }

            if (time <= 0) {

                clearInterval(timerInterval);

                quizForm.submit();

                return;
            }

            time--;

        }, 1000);


        /* Stop the timer when the user submits manually */
        quizForm.addEventListener('submit', function () {
            clearInterval(timerInterval);
        });

    </script>

</body>
</html>
