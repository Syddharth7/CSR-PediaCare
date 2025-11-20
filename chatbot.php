

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$response = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = sanitize($_POST['question']);
    $question_lower = strtolower($question);
    
    // Search for matching response in database
    $stmt = $conn->prepare("SELECT response FROM chatbot_responses WHERE LOWER(keyword) LIKE ?");
    $search_term = "%$question_lower%";
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $response = $result->fetch_assoc()['response'];
    } else {
        // Default response
        $response = "I'm sorry, I don't have information about that specific topic. Please try asking about: fever, BMI, vaccines, nutrition, or growth. For specific medical concerns, please consult with a healthcare professional.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Chatbot - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .chatbot-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .chat-window {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .chat-header {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: var(--white);
            padding: 20px;
            text-align: center;
        }
        .chat-header i {
            font-size: 36px;
            margin-bottom: 10px;
        }
        .chat-messages {
            padding: 30px;
            min-height: 400px;
            max-height: 500px;
            overflow-y: auto;
        }
        .message {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
        }
        .message.user {
            flex-direction: row-reverse;
        }
        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin: 0 10px;
        }
        .message.bot .message-avatar {
            background: var(--primary-color);
            color: var(--white);
        }
        .message.user .message-avatar {
            background: var(--secondary-color);
            color: var(--white);
        }
        .message-content {
            max-width: 70%;
            padding: 15px;
            border-radius: 12px;
            line-height: 1.6;
        }
        .message.bot .message-content {
            background: var(--gray-light);
            color: var(--dark-color);
        }
        .message.user .message-content {
            background: var(--primary-color);
            color: var(--white);
        }
        .chat-input-area {
            padding: 20px;
            border-top: 2px solid var(--light-color);
        }
        .chat-input-form {
            display: flex;
            gap: 10px;
        }
        .chat-input-form input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid var(--light-color);
            border-radius: 25px;
            font-size: 14px;
        }
        .chat-input-form button {
            padding: 12px 25px;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
        }
        .quick-questions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .quick-question {
            padding: 8px 15px;
            background: var(--light-color);
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
        }
        .quick-question:hover {
            background: var(--primary-color);
            color: var(--white);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-comments"></i> Health Chatbot</h1>
                    <p>Ask questions about child health and wellness</p>
                </div>
            </div>
            
            <div class="chatbot-container">
                <div class="chat-window">
                    <div class="chat-header">
                        <i class="fas fa-robot"></i>
                        <h2>PediaCare Health Assistant</h2>
                        <p style="font-size: 14px; opacity: 0.9;">Ask me about child health topics</p>
                    </div>
                    
                    <div class="chat-messages">
                        <div class="message bot">
                            <div class="message-avatar">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div class="message-content">
                                Hello! I'm your PediaCare Health Assistant. I can help answer questions about:
                                <ul style="margin: 10px 0 0 20px;">
                                    <li>Fever and symptoms</li>
                                    <li>BMI and weight management</li>
                                    <li>Vaccinations</li>
                                    <li>Nutrition and diet</li>
                                    <li>Growth and development</li>
                                </ul>
                                How can I help you today?
                            </div>
                        </div>
                        
                        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                        <div class="message user">
                            <div class="message-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="message-content">
                                <?php echo htmlspecialchars($_POST['question']); ?>
                            </div>
                        </div>
                        
                        <div class="message bot">
                            <div class="message-avatar">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div class="message-content">
                                <?php echo nl2br($response); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="chat-input-area">
                        <form method="POST" class="chat-input-form">
                            <input type="text" name="question" placeholder="Type your question here..." required autofocus>
                            <button type="submit">
                                <i class="fas fa-paper-plane"></i> Send
                            </button>
                        </form>
                        
                        <div class="quick-questions">
                            <div class="quick-question" onclick="askQuestion('What is BMI?')">What is BMI?</div>
                            <div class="quick-question" onclick="askQuestion('Tell me about fever')">Tell me about fever</div>
                            <div class="quick-question" onclick="askQuestion('Vaccination schedule')">Vaccination schedule</div>
                            <div class="quick-question" onclick="askQuestion('Healthy nutrition')">Healthy nutrition</div>
                            <div class="quick-question" onclick="askQuestion('Child growth')">Child growth</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function askQuestion(question) {
            document.querySelector('input[name="question"]').value = question;
            document.querySelector('.chat-input-form').submit();
        }
        
        // Auto-scroll to bottom of messages
        const chatMessages = document.querySelector('.chat-messages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
</body>
</html>