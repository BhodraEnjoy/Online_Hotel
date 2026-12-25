
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Hotel Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --gold: #c4a661;
            --dark-bg: #1a1a1a;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop') no-repeat center/cover;
            position: relative;
            color: white;
        }

        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.65);
        }

        .hero-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
        }

        .btn-custom {
            padding: 12px 35px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        /* ROOM CARDS */
        .room-card {
            transition: 0.4s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .room-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }

        .room-img {
            height: 250px;
            object-fit: cover;
        }

        .price-tag {
            color: var(--gold);
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* CHATBOT WIDGET STYLES */
        #chat-trigger {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 65px;
            height: 65px;
            background: var(--gold);
            color: black;
            border-radius: 50%;
            border: none;
            font-size: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            cursor: pointer;
            z-index: 2000;
            transition: 0.3s;
        }

        #chat-trigger:hover {
            transform: scale(1.1);
            background: white;
        }

        #chat-container {
            position: fixed;
            bottom: 110px;
            right: 30px;
            width: 360px;
            height: 500px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            display: none;
            flex-direction: column;
            overflow: hidden;
            z-index: 2000;
            border: 1px solid rgba(0,0,0,0.05);
        }

        #chat-header {
            background: var(--dark-bg);
            color: var(--gold);
            padding: 20px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #fcfcfc;
        }

        .bot-msg, .user-msg {
            padding: 12px 18px;
            border-radius: 18px;
            font-size: 14px;
            line-height: 1.4;
            max-width: 85%;
        }

        .bot-msg {
            background: #f0f0f0;
            align-self: flex-start;
            color: #333;
            border-bottom-left-radius: 2px;
        }

        .user-msg {
            background: var(--gold);
            color: black;
            align-self: flex-end;
            border-bottom-right-radius: 2px;
            font-weight: 500;
        }

        #chat-input-area {
            padding: 15px 20px;
            background: white;
            border-top: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #user-input {
            flex: 1;
            border: 1px solid #eee;
            padding: 10px 18px;
            border-radius: 25px;
            outline: none;
            background: #f9f9f9;
        }

        #chat-input-area button {
            background: none;
            border: none;
            color: var(--gold);
            font-size: 22px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-3 sticky-top">
    <a class="navbar-brand fw-bold" href="#">
        <i class="fas fa-crown text-warning me-2"></i> LuxeStay
    </a>

    <div class="ms-auto d-flex align-items-center">
        <?php if (isset($_SESSION['user'])): ?>
            <span class="text-white me-3 d-none d-md-inline">
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']['name']); ?></strong>
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm px-3">Logout</a>
        <?php else: ?>
            <a href="pages/login.php" class="btn btn-outline-light btn-sm me-2 px-3">Login</a>
            <a href="pages/register.php" class="btn btn-warning btn-sm px-3 text-dark fw-bold">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="hero">
    <div class="overlay"></div>
    <div class="container text-center hero-content">
        <h1 class="display-3 fw-bold animate__animated animate__fadeInDown">
            Discover Pure Luxury
        </h1>

        <p class="lead mb-4 animate__animated animate__fadeInUp">
            The ultimate sanctuary for elegance and comfort.
        </p>

        <div class="animate__animated animate__zoomIn">
            <?php if (isset($_SESSION['user'])): ?>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn btn-warning btn-custom">Admin Panel</a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-warning btn-custom">Go to Dashboard</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="pages/rooms.php" class="btn btn-outline-light btn-custom me-2">Browse Rooms</a>
                <a href="pages/register.php" class="btn btn-warning btn-custom text-dark">Join Now</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Signature Suites</h2>
        <div style="width: 60px; height: 3px; background: var(--gold); margin: 15px auto;"></div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card room-card shadow-sm">
                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=2070" class="room-img">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Deluxe Garden View</h5>
                    <p class="text-muted small">Elegant spaces with modern amenities.</p>
                    <div class="d-flex justify-content-between align-items:center">
                        <span class="price-tag">$120 <small class="text-muted">/ night</small></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card room-card shadow-sm">
                <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?q=80&w=2070" class="room-img">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Executive Royal Suite</h5>
                    <p class="text-muted small">Experience the pinnacle of royalty.</p>
                    <div class="d-flex justify-content-between align-items:center">
                        <span class="price-tag">$250 <small class="text-muted">/ night</small></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card room-card shadow-sm">
                <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=2070" class="room-img">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Family Master Suite</h5>
                    <p class="text-muted small">Comfort for the entire family.</p>
                    <div class="d-flex justify-content-between align-items:center">
                        <span class="price-tag">$180 <small class="text-muted">/ night</small></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="pages/rooms.php" class="btn btn-dark px-5 py-2 rounded-pill">View All Accommodations</a>
    </div>
</div>

<div id="chat-container" class="animate__animated">
    <div id="chat-header">
        <span><i class="fas fa-crown me-2"></i> Luxe Concierge</span>
        <span onclick="toggleChat()" style="cursor:pointer; font-size: 20px;">&times;</span>
    </div>

    <div id="chat-box">
        <div class="bot-msg">Welcome to Bangali Luxury Hotel. I am your personal concierge. How may I assist you with your stay?</div>
    </div>

    <div id="chat-input-area">
        <input type="text" id="user-input" placeholder="Ask about rooms, prices..." onkeypress="handleEnter(event)">
        <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<button id="chat-trigger" onclick="toggleChat()">
    <i class="fas fa-comment-dots"></i>
</button>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0 small">239007075 Bhodra Enjoy 博拉 . All rights reserved © 2026.</p>
</footer>

<script>
    const chatContainer = document.getElementById('chat-container');
    const chatBox = document.getElementById('chat-box');
    const userInput = document.getElementById('user-input');

    function toggleChat() {
        if (chatContainer.style.display === 'flex') {
            chatContainer.classList.remove('animate__fadeInUp');
            chatContainer.classList.add('animate__fadeOutDown');
            setTimeout(() => {
                chatContainer.style.display = 'none';
            }, 500);
        } else {
            chatContainer.style.display = 'flex';
            chatContainer.classList.remove('animate__fadeOutDown');
            chatContainer.classList.add('animate__fadeInUp');
        }
    }

    function handleEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        const text = userInput.value.trim();
        if (text === "") return;

        appendMessage(text, 'user-msg');
        userInput.value = "";

        // Simulated Response
        setTimeout(() => {
            const response = getBotResponse(text.toLowerCase());
            appendMessage(response, 'bot-msg');
        }, 1000);
    }

    function appendMessage(text, className) {
        const msgDiv = document.createElement('div');
        msgDiv.className = className;
        msgDiv.innerText = text;
        chatBox.appendChild(msgDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function getBotResponse(input) {
        if (input.includes("price") || input.includes("cost") || input.includes("how much")) {
            return "Our luxury rooms start from $120/night for Deluxe Suites up to $250/night for Royal Executive Suites.";
        } else if (input.includes("book") || input.includes("available")) {
            return "You can check availability and book directly through our 'Browse Rooms' section. Would you like me to take you there?";
        } else if (input.includes("location") || input.includes("where")) {
            return "We are located in the heart of the capital's premium business district, overlooking the city skyline.";
        } else if (input.includes("hello") || input.includes("hi") || input.includes("hey")) {
            return "Greetings! How can I assist you with your luxury stay today?";
        } else {
            return "I am here to help! Feel free to ask about room types, pricing, or our hotel amenities.";
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
