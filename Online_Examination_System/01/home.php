<!DOCTYPE html>
<html>
<head>
    <title>Online Examination System</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <header>
        <h1>Online Examination System</h1>
        <nav>
            <ul>
                <li><a href="/01/home.php" class=" nav active">Home</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="/04/About.php">About</a></li>
            </ul>
        </nav>
        <div id="timmer">
            <div class="alltime">
                <div id="hours">00</div>
            </div>
            <div class="alltime">
                <div id="minutes">00</div>
            </div>
            <div class="alltime">
                <div id="seconds">00</div>
            </div>
            <div class="disampm">
                <div id="ampm">AM</div>
            </div>
        </div>
    </header>

    <main>
        <section class="user-info">
            <h2>EP21321212 Karen William</h2>
            <p>200522702422, 654 Britch Street</p>

            <button class="tab-button active">Exams</button>
            <button class="tab-button">Notice Board</button>
            <button class="tab-button">My Exams</button>
            <button class="tab-button">Inquiries</button>
        </section>

        <section class="exam-section">
            <h2>Exams</h2>
            <ul>
                <li>
                    <h3>Photoshop Advanced</h3>
                    <p>The exam held on a 23 Aug from 18:00 to 20:00.</p>
                    <button class="enroll-btn">Enroll Exam</button>
                    <div class="expand-collapse">
                        <i class="fa fa-chevron-down"></i>
                    </div>
                </li>
                <li>
                    <h3>Color Psychology Advanced</h3>
                    <p>...</p>
                    <button class="enroll-btn">Enroll Exam</button>
                    <div class="expand-collapse">
                        <i class="fa fa-chevron-down"></i>
                    </div>
                </li>
                <li>
                    <h3>Illustration Intermediate</h3>
                    <p>...</p>
                    <button class="enroll-btn">Enroll Exam</button>
                    <div class="expand-collapse">
                        <i class="fa fa-chevron-down"></i>
                    </div>
                </li>
            </ul>
        </section>
    </main>

    <footer>
        <p>Copyright © 2024 Website. All rights reserved.</p>
    </footer>

    <script src="home.js"></script>
</body>
</html>