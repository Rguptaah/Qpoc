<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ---------------- CONFIG ----------------
$dbHost = 'localhost';
$dbName = 'qpoc';
$dbUser = 'root';
$dbPass = '';

// Logo path
$logoPath = '/qpoc/logo/newlogoccras_questionnaire.jpeg';

function connect_pdo($dbHost, $dbName, $dbUser, $dbPass)
{
    return new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

// ---------------- AUTHENTICATION ----------------
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
            exit;
        } else {
            $loginError = 'Invalid credentials.';
        }
    } catch (PDOException $e) {
        $loginError = 'DB Error: ' . $e->getMessage();
    }
}

if (!isset($_SESSION['user_id'])) {
    // Show Login Page
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Login - Questionnaire POC</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                background: #f6f9fb;
                padding: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0
            }

            .card {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
                width: 100%;
                max-width: 400px
            }

            input {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                border: 1px solid #ddd;
                border-radius: 5px;
                box-sizing: border-box
            }

            button {
                width: 100%;
                padding: 10px;
                background: #0ea5a4;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px
            }

            .error {
                color: red;
                margin-bottom: 10px;
                font-size: 14px
            }

            .logo {
                height: 56px;
                display: block;
                margin: 0 auto 20px
            }
        </style>
    </head>

    <body>
        <div class="card">
            <img src="<?php echo htmlspecialchars($logoPath); ?>" class="logo" alt="logo">
            <h2 style="text-align:center;margin-top:0">Login</h2>
            <?php if ($loginError): ?>
                <div class="error"><?php echo htmlspecialchars($loginError); ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="login">
                <label>Username</label>
                <input type="text" name="username" required>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit">Sign In</button>
            </form>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// ---------------- APP CONTEXT ----------------
$currentUserRole = $_SESSION['role'];
$currentUserId = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? 'dashboard';
$lang = $_POST['lang'] ?? $_GET['lang'] ?? 'en';

// ---------------- DEFINITIONS ----------------
$categories = [
    'cat1' => ['label' => 'Vishamagni', 'count' => 7, 'max' => 35],
    'cat2' => ['label' => 'Tikshnagni', 'count' => 5, 'max' => 25],
    'cat3' => ['label' => 'Mandagni', 'count' => 10, 'max' => 50],
    'cat4' => ['label' => 'Samagni', 'count' => 4, 'max' => 20],
];

$cat_map = [];
foreach ([1, 4, 5, 6, 9, 11, 18] as $n) {
    $cat_map[$n] = 'cat1';
}
foreach ([2, 3, 7, 8, 12] as $n) {
    $cat_map[$n] = 'cat2';
}
foreach ([13, 14, 15, 16, 17, 19, 20, 21, 22, 23] as $n) {
    $cat_map[$n] = 'cat3';
}
foreach ([10, 24, 25, 26] as $n) {
    $cat_map[$n] = 'cat4';
}

$question_texts = [
    1 => ['en' => "I feel energetic and able to complete daily tasks without excessive fatigue.", 'hi' => "मैं ऊर्जावान महसूस करता/करती हूँ और अत्यधिक थकान के बिना दैनिक कार्य पूरे कर सकता/सकती हूँ।"],
    2 => ['en' => "I am satisfied with the quality of my sleep during the past month.", 'hi' => "मैं पिछले महीने के दौरान अपनी नींद की गुणवत्ता से संतुष्ट हूँ।"],
    3 => ['en' => "I can concentrate on tasks without being easily distracted.", 'hi' => "मैं आसानी से विचलित हुए बिना कार्यों पर ध्यान केंद्रित कर सकता/सकती हूँ।"],
    4 => ['en' => "I find it easy to maintain a balanced diet most days.", 'hi' => "मुझे अधिकांश दिनों में संतुलित आहार बनाए रखना आसान लगता है।"],
    5 => ['en' => "I feel comfortable with my current level of physical activity.", 'hi' => "मैं अपनी वर्तमान शारीरिक गतिविधि के स्तर के साथ सहज महसूस करता/करती हूँ।"],
    6 => ['en' => "I rarely experience sudden or unexplained mood swings.", 'hi' => "मुझे शायद ही कभी अचानक या अस्पष्टीकृत मिजाज में बदलाव का अनुभव होता है।"],
    7 => ['en' => "I can manage stress effectively in most situations.", 'hi' => "मैं अधिकांश स्थितियों में तनाव को प्रभावी ढंग से प्रबंधित कर सकता/सकती हूँ।"],
    8 => ['en' => "I have a reliable support network when I need help.", 'hi' => "जब मुझे मदद की आवश्यकता होती है तो मेरे पास एक विश्वसनीय सहायता नेटवर्क होता है।"],
    9 => ['en' => "I am generally satisfied with my weight and body composition.", 'hi' => "मैं आम तौर पर अपने वजन और शारीरिक बनावट से संतुष्ट हूँ।"],
    10 => ['en' => "I can complete physical tasks that require strength or endurance.", 'hi' => "मैं शारीरिक कार्यों को पूरा कर सकता/सकती हूँ जिनके लिए ताकत या सहनशक्ति की आवश्यकता होती है।"],
    11 => ['en' => "I rarely experience digestive discomfort such as bloating or pain.", 'hi' => "मुझे शायद ही कभी सूजन या दर्द जैसी पाचन संबंधी परेशानी का अनुभव होता है।"],
    12 => ['en' => "I drink enough water and stay properly hydrated during the day.", 'hi' => "मैं दिन के दौरान पर्याप्त पानी पीता/पीती हूँ और हाइड्रेटेड रहता/रहती हूँ।"],
    13 => ['en' => "I follow routines that help me stay organized and productive.", 'hi' => "मैं उन दिनचर्या का पालन करता/करती हूँ जो मुझे व्यवस्थित और उत्पादक बने रहने में मदद करती हैं।"],
    14 => ['en' => "I can control impulses that may negatively affect my health.", 'hi' => "मैं उन आवेगों को नियंत्रित कर सकता/सकती हूँ जो मेरे स्वास्थ्य को नकारात्मक रूप से प्रभावित कर सकते हैं।"],
    15 => ['en' => "I feel emotionally balanced and resilient to setbacks.", 'hi' => "मैं भावनात्मक रूप से संतुलित और असफलताओं के प्रति लचीला महसूस करता/करती हूँ।"],
    16 => ['en' => "I regularly engage in activities that promote mental well-being.", 'hi' => "मैं नियमित रूप से उन गतिविधियों में संलग्न रहता/रहती हूँ जो मानसिक कल्याण को बढ़ावा देती हैं।"],
    17 => ['en' => "I find it easy to fall asleep and wake up feeling refreshed.", 'hi' => "मुझे सोना और तरोताजा महसूस करते हुए जागना आसान लगता है।"],
    18 => ['en' => "I maintain good posture and ergonomics during my typical day.", 'hi' => "मैं अपने सामान्य दिन के दौरान अच्छा आसन और एर्गोनॉमिक्स बनाए रखता/रखती हूँ।"],
    19 => ['en' => "I limit my intake of highly processed or fast foods.", 'hi' => "मैं अत्यधिक प्रसंस्कृत या फास्ट फूड का सेवन सीमित करता/करती हूँ।"],
    20 => ['en' => "I feel confident in my ability to maintain personal hygiene routines.", 'hi' => "मैं व्यक्तिगत स्वच्छता दिनचर्या बनाए रखने की अपनी क्षमता में आश्वस्त महसूस करता/करती हूँ।"],
    21 => ['en' => "I avoid using substances in ways that may harm my health.", 'hi' => "मैं ऐसे पदार्थों के उपयोग से बचता/बचती हूँ जो मेरे स्वास्थ्य को नुकसान पहुँचा सकते हैं।"],
    22 => ['en' => "I follow medical advice and attend recommended health checkups.", 'hi' => "मैं चिकित्सा सलाह का पालन करता/करती हूँ और अनुशंसित स्वास्थ्य जांच में भाग लेता/लेती हूँ।"],
    23 => ['en' => "I feel that my breathing and respiratory health are good.", 'hi' => "मुझे लगता है कि मेरी सांस और श्वसन स्वास्थ्य अच्छा है।"],
    24 => ['en' => "I am able to talk clearly and express myself when needed.", 'hi' => "मैं स्पष्ट रूप से बात करने और जरूरत पड़ने पर खुद को व्यक्त करने में सक्षम हूँ।"],
    25 => ['en' => "I find it easy to adapt my routine when circumstances change.", 'hi' => "परिस्थितियाँ बदलने पर मुझे अपनी दिनचर्या को अनुकूलित करना आसान लगता है।"],
    26 => ['en' => "Overall, I consider my current health to be satisfactory.", 'hi' => "कुल मिलाकर, मैं अपने वर्तमान स्वास्थ्य को संतोषजनक मानता/मानती हूँ।"]
];

$likert_labels = [
    1 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    2 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    3 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    4 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    5 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    6 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    7 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    8 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    9 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    10 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    11 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    12 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    13 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    14 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    15 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    16 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    17 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    18 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    19 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    20 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    21 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    22 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    23 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    24 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    25 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']],
    26 => ['en' => ['Strongly disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly agree'], 'hi' => ['दृढ़ता से असहमत', 'असहमत', 'तटस्थ', 'सहमत', 'दृढ़ता से सहमत']]
];


$quest2 = [
    1 => "My appetite is",
    2 => "When I eat, I feel full after",
    3 => "I feel hungry",
    4 => "Food tastes",
    5 => "Compared to when I was 50, food tastes",
    6 => "Normally, I eat",
    7 => "I feel sick or nauseated when I eat",
    8 => "Most of the time my mood is",
];

$opt2 = [
    1 => [
        "Very poor",
        "Poor",
        "Average",
        "Good",
        "Very good"
    ],
    2 => [
        "Eating only a few mouthfuls",
        "Eating about a third of a plate/meal",
        "Eating over half of a plate/meal",
        "Eating most of the food",
        "Hardly ever"
    ],
    3 => [
        "Never",
        "Ocassionally",
        "Some of the time",
        "Most of the time",
        "All of the time"
    ],
    4 => [
        "Very bad",
        "Bad",
        "Average",
        "Good",
        "Very good"
    ],
    5 => [
        "Much worse",
        "Worse",
        "Just as good",
        "Better",
        "Much better"
    ],
    6 => [
        "Less than one regular meal a day",
        "One meal a day",
        "Two meals a day",
        "Three meals a day",
        "More than three meals a day (including snacks)"
    ],
    7 => [
        "Most times",
        "Often",
        "Sometimes",
        "Rarely",
        "Never"
    ],
    8 => [
        "Very sad",
        "Sad",
        "Neither sad nor happy",
        "Happy",
        "Very Happy"
    ]
];


$quest3 = [
    1 => ['en' => "Has your general emotional well-being been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं की वजह से आपका सामान्य भावनात्मक स्वास्थ्य बाधित रहा है?"],
    2 => ['en' => "Have you been irritable, tense or frustrated in the last 2 weeks because of your stomach problems?", 'hi' => "क्या अपने पेट की समस्याओं की वजह से आप पिछ्ले दो सप्ताहों के दौरान चिडचिड़े , तनावग्रस्त या व्याकुल रहे हैं?"],
    3 => ['en' => "Has your ability to engage in things you usually do for fun (recreations, going out, hobbies, sports, etc.) been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान, आपके पेट की समस्याओं की वजह से काम करने की आपकी क्षमता बाधित रही है जो आप आमतौर से आनंद के लिए (मनोरंजन, बाहर जाना, शौक, खेलकूद आदि ) करते थे?"],
    4 => ['en' => "Has your enjoyment of things you usually do for fun (recreations, going out, hobbies, sports, etc.) been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान, आपके पेट की समस्याओं की वजह से उन कामों में मिलने वाला आपका आनंद बाधित रहा है जो आप आमतौर से आनंद के लिए (मनोरंजन, बाहर जाना, शौक, खेलकूद आदि ) करते हैं?"],
    5 => ['en' => "Has your ability to eat or drink (including when, what, and how much) been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपकी खाने या पीने की क्षमता (कब, क्या और कितनी को शामिल करते हुए) बाधित रही है?"],
    6 => ['en' => "Has your enjoyment of eating and/or drinking been disturbed by your stomach problems in the last 2 weeks? (Please also include your appetite and how you feel after food or drink.)", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण खाने और/या पीने का आपका आनंद बाधित रहा है। (कृपया अपनी भूख और यह भी शामिल करें कि भोजन या पीने के बाद आप कैसा महसूस करते हैं"],
    7 => ['en' => "Have you wondered whether you will always have these stomach problems, in the last 2 weeks?", 'hi' => "क्या आपने पिछ्ले दो सप्ताहों के दौरान सोचा कि क्या आपको पेट की ये समस्याएं सदैव रहेंगी?"],
    8 => ['en' => "Have you thought that your stomach problems might be due to a very serious illness (e.g. cancer or a heart problem), in the last 2 weeks?", 'hi' => "पिछ्ले दो सप्ताहों के दौरान क्या आपने सोचा कि आपके पेट की समस्याएं, किसी बहुत गंभीर बीमारी (उदा. कैंसर या हृदय में समस्या) के कारण हो सकती हैं?"],
    9 => ['en' => "Has your ability to work or study been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपकी कार्य या अध्ययन करने की क्षमता बाधित हुई है?"],
    10 => ['en' => "Has your enjoyment of work or study been disturbed by your stomach problems in the last 2 weeks?", 'hi' => "क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपके कार्य या अध्ययन का आनंद बाधित हुआ है?"],
];

$opt3 = [
    1 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    2 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    3 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    4 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely', 'Not applicable (I have not been able to do any of these things in the past 2 weeks)'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक', 'लागू नहीं (मैं पिछले 2 सप्ताहों में इनमें से कोई भी काम करने में सक्षम नहीं रहा/रही हूँ)']],
    5 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    6 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    7 => ['en' => ['Almost never', 'Sometimes', 'Fairly often', 'Very often', 'Always'], 'hi' => ['लगभग कभी नहीं', 'कभी-कभार', 'कई बार', 'बहुत बार', 'सदैव']],
    8 => ['en' => ['Almost never', 'Sometimes', 'Fairly often', 'Very often', 'Always'], 'hi' => ['लगभग कभी नहीं', 'कभी-कभार', 'कई बार', 'बहुत बार', 'सदैव']],
    9 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely', 'Not applicable (I do not work or study).'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक', 'लागू नहीं (मैं कार्य या अध्ययन नहीं करता)']],
    10 => ['en' => ['Not at all', 'Slightly', 'Moderately', 'Quite a bit', 'Extremely', 'Not applicable (I have not worked or studied in the last 2 weeks).'], 'hi' => ['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक', 'लागू नहीं (पिछ्ले दो सप्ताहों में मैंने कार्य या अध्ययन नहीं किया)']],
];

function get_current_lang($lang)
{
    $langchange = 'en';
    if ($lang === 'hi') {
        $langchange = 'hi';
    }
    return $langchange;
}

function render_options($options, $lang)
{
    $html = '';
    foreach ($options as $val => $lab) {
        $html .= "<label style='margin-right:1.1rem; display:inline-block; margin-bottom:5px;'><input type='radio' name='opt' value='{$val}' required> " . htmlspecialchars($lab[$lang]) . "</label>";
    }
    return $html;
}

function render_quest3($quest, $options, $lang)
{
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext[$lang]) . "</label><div>A: " . render_likert('q3_' . $qnum, $options[$qnum][$lang]) . "</div></div>";
    }
    return $html;
}
function render_quest2($quest, $options)
{
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext) . "</label><div>A: " . render_likert('q2_' . $qnum, $options[$qnum]) . "</div></div>";
    }
    return $html;
}

function render_quest($quest, $options, $lang)
{
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext[$lang]) . "</label><div>A: " . render_likert('q' . $qnum, $options[$qnum][$lang]) . "</div></div>";
    }
    return $html;
}

function render_likert($name, $labels)
{
    $html = '';
    foreach ($labels as $val => $lab) {
        $i = $val * 2;
        $html .= "<label style='margin-right:1.1rem; display:inline-block; margin-bottom:5px;'><input type='radio' name='{$name}' value='{$val}' required> " . htmlspecialchars($lab) . "</label>";
    }
    return $html;
}

// ---------------- ROUTER / CONTROLLER ----------------

// 1. Analytics (Admin Only)
if ($action === 'analytics' && $currentUserRole === 'admin') {
    $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);

    // Calculations
    $totalP = $pdo->query("SELECT COUNT(*) FROM responses_q1")->fetchColumn();
    $avgTotal = $pdo->query("SELECT AVG(total_pct) FROM responses_q1")->fetchColumn();
    $avgC1 = $pdo->query("SELECT AVG(cat1_pct) FROM responses_q1")->fetchColumn();
    $avgC2 = $pdo->query("SELECT AVG(cat2_pct) FROM responses_q1")->fetchColumn();
    $avgC3 = $pdo->query("SELECT AVG(cat3_pct) FROM responses_q1")->fetchColumn();
    $avgC4 = $pdo->query("SELECT AVG(cat4_pct) FROM responses_q1")->fetchColumn();

    // Gender distribution
    $genders = $pdo->query("SELECT respondent_gender, COUNT(*) as c FROM responses_q1 GROUP BY respondent_gender")->fetchAll(PDO::FETCH_KEY_PAIR);

    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Analytics</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f6f9fb;
                padding: 20px
            }

            .card {
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05)
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin-top: 20px
            }

            .stat-box {
                background: #fafbfc;
                padding: 20px;
                border: 1px solid #eee;
                border-radius: 8px;
                text-align: center
            }

            .stat-val {
                font-size: 2rem;
                font-weight: bold;
                color: #0ea5a4
            }

            .stat-label {
                color: #666
            }
        </style>
    </head>

    <body>
        <div class="card" style="max-width:1000px;margin:0 auto">
            <h2>Analytics Dashboard</h2>
            <p><a href="?">Back to Dashboard</a></p>

            <div class="grid">
                <div class="stat-box">
                    <div class="stat-val"><?php echo $totalP; ?></div>
                    <div class="stat-label">Total Patients</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val"><?php echo number_format($avgTotal, 1); ?>%</div>
                    <div class="stat-label">Avg Total Score</div>
                </div>
            </div>

            <h3>Category Averages</h3>
            <div class="grid">
                <div class="stat-box">
                    <div class="stat-val"><?php echo number_format($avgC1, 1); ?>%</div>
                    <div class="stat-label">Cat 1</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val"><?php echo number_format($avgC2, 1); ?>%</div>
                    <div class="stat-label">Cat 2</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val"><?php echo number_format($avgC3, 1); ?>%</div>
                    <div class="stat-label">Cat 3</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val"><?php echo number_format($avgC4, 1); ?>%</div>
                    <div class="stat-label">Cat 4</div>
                </div>
            </div>

            <h3>Gender Distribution</h3>
            <div class="grid">
                <?php foreach ($genders as $g => $c): ?>
                    <div class="stat-box">
                        <div class="stat-val"><?php echo $c; ?></div>
                        <div class="stat-label"><?php echo htmlspecialchars($g ?: 'Not specified'); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// 2. Manage Users (Admin Only)
if ($action === 'manage_users' && $currentUserRole === 'admin') {
    $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
    $msg = '';

    // Add User
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subaction']) && $_POST['subaction'] === 'add_user') {
        $new_u = trim($_POST['new_username']);
        $new_p = $_POST['new_password'];
        $new_r = $_POST['new_role'];
        if ($new_u && $new_p) {
            $hash = password_hash($new_p, PASSWORD_BCRYPT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:u, :p, :r)");
                $stmt->execute([':u' => $new_u, ':p' => $hash, ':r' => $new_r]);
                $msg = "User added successfully.";
            } catch (PDOException $e) {
                $msg = "Error adding user: " . $e->getMessage();
            }
        }
    }
    // Delete User
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subaction']) && $_POST['subaction'] === 'delete_user') {
        $duid = (int) $_POST['user_id'];
        if ($duid != $currentUserId) { // Prevent self-delete
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$duid]);
            $msg = "User deleted.";
        } else {
            $msg = "Cannot delete yourself.";
        }
    }

    // List Users
    $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Manage Users</title>
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                background: #f6f9fb;
                padding: 20px
            }

            .card {
                background: white;
                padding: 20px;
                border-radius: 8px;
                max-width: 800px;
                margin: 0 auto;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05)
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px
            }

            th,
            td {
                border-bottom: 1px solid #eee;
                padding: 10px;
                text-align: left
            }

            input,
            select {
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px
            }
        </style>
    </head>

    <body>
        <div class="card">
            <h2>Manage Users</h2>
            <p><a href="?">Back to Dashboard</a></p>
            <?php if ($msg)
                echo "<p style='color:green'>$msg</p>"; ?>

            <h3>Add New User</h3>
            <form method="post">
                <input type="hidden" name="action" value="manage_users">
                <input type="hidden" name="subaction" value="add_user">
                <input type="text" name="new_username" placeholder="Username" required>
                <input type="password" name="new_password" placeholder="Password" required>
                <select name="new_role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit"
                    style="padding:8px 16px;background:#0ea5a4;color:white;border:none;border-radius:4px;cursor:pointer">Add</button>
            </form>

            <h3>Existing Users</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['role']); ?></td>
                        <td><?php echo $u['created_at']; ?></td>
                        <td>
                            <?php if ($u['id'] != $currentUserId): ?>
                                <form method="post" style="display:inline" onsubmit="return confirm('Delete user?');">
                                    <input type="hidden" name="action" value="manage_users">
                                    <input type="hidden" name="subaction" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <button type="submit"
                                        style="background:none;border:none;color:red;cursor:pointer;padding:0;font-size:1rem">Delete</button>
                                </form>
                            <?php else: ?>
                                (You)
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// 2. New Patient / Start Questionnaire
// If "new patient" requested via GET, show form
if ($action === 'new_patient') {
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>New Patient</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                background: #f6f9fb;
                padding: 18px
            }

            .card {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06)
            }

            input,
            select {
                width: 100%;
                padding: 10px;
                margin: 5px 0 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                box-sizing: border-box
            }

            .btn {
                padding: 10px 20px;
                background: #0ea5a4;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer
            }
        </style>
    </head>

    <body>
        <div class="card">
            <h2>New Patient Entry</h2>
            <form method="post"><input type="hidden" name="action" value="start_questionnaire">
                <label>Full Name</label><input type="text" name="name" required>
                <label>Email (Optional)</label><input type="email" name="email">
                <label>Age</label><input type="number" name="age" required>
                <label>Gender</label><select name="gender" required>
                    <option value="">Select...</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
                <button type="submit" class="btn">Start Questionnaire</button>
            </form>
            <p><a href="?">Cancel</a></p>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// 3. Handle Questionnaire Submission & Rendering form
if ($action === 'start_questionnaire') {

    // RESUME MODE
    if (isset($_SESSION['resume_patient'])) {
        $rp = $_SESSION['resume_patient'];

        $patient_ref_id = $rp['patient_ref_id'];
        $name   = $rp['name'];
        $email  = $rp['email'];
        $age    = $rp['age'];
        $gender = $rp['gender'];
        $resume_tab = $rp['resume_tab'];

        unset($_SESSION['resume_patient']);
    }

    // Display Questionnaire Form
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $patient_ref_id = 'PID-' . date('Ymd') . '-' . mt_rand(1000, 9999);
        ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Questionnaire</title>
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <style>
                body {
                    font-family: Arial, Helvetica, sans-serif;
                    background: #eef6f6;
                    margin: 0;
                    padding: 0
                }

                header {
                    background: linear-gradient(135deg, #0ea5a4, #4dd0c8);
                    padding: 18px;
                    color: white;
                    display: flex;
                    align-items: center;
                    justify-content: space-between
                }

                .logo {
                    height: 56px
                }

                .container {
                    max-width: 980px;
                    margin: 22px auto;
                    padding: 18px
                }

                .card {
                    background: white;
                    padding: 18px;
                    border-radius: 8px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06)
                }

                .qblock {
                    margin-bottom: 12px;
                    padding: 12px;
                    border-radius: 6px;
                    background: #fbfbfd
                }

                label.q {
                    display: block;
                    font-weight: 600;
                    margin-bottom: 8px
                }

                .submit {
                    background: #0ea5a4;
                    color: white;
                    border: none;
                    padding: 10px 16px;
                    border-radius: 6px;
                    font-size: 1rem;
                    cursor: pointer
                }

                .row {
                    display: flex;
                    gap: 18px;
                    margin-bottom: 22px
                }

                .col-md-4 {
                    flex: 1
                }

                .tab-card {
                    cursor: pointer;
                    transition: all 0.3s ease;
                    border: 2px solid transparent
                }

                .tab-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1)
                }

                .tab-card.active {
                    border-color: #0ea5a4;
                    background: #f0fffe
                }

                .tab-content {
                    display: none
                }

                .tab-content.active {
                    display: block
                }

                .lang-btn {
                    padding: 6px 14px;
                    border-radius: 20px;
                    border: 1px solid #0ea5a4;
                    text-decoration: none;
                    font-size: 0.85rem;
                    color: #0ea5a4;
                    background: white;
                    transition: all 0.2s ease;
                }

                .lang-btn:hover {
                    background: #0ea5a4;
                    color: white;
                }

                .lang-btn.active {
                    background: #0ea5a4;
                    color: white;
                }

                input[type="number"],
                select {
                    width: 100%;
                    padding: 10px;
                    margin: 5px 0 15px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    box-sizing: border-box
                }
            </style>
        </head>

        <body>
            <header>
                <div style="display:flex;align-items:center;gap:12px"><img
                        src="<?php echo htmlspecialchars($logoPath ?? ''); ?>" alt="logo" class="logo">
                    <div>
                        <div style="font-weight:700">Patient Assessment</div>
                        <div style="font-size:0.9rem">Ref: <?php echo $patient_ref_id; ?></div>
                    </div>
                </div>
            </header>
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card tab-card active" onclick="showTab('q1', this)">
                            <strong>Questionnaire 1</strong><br>
                            <small>Nutritional Assessment and Quality of Life</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card tab-card" onclick="showTab('q2', this)">
                            <strong>Questionnaire 2</strong><br>
                            <small>CNAQ Appetite Questionnaire</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card tab-card" onclick="showTab('q3', this)">
                            <strong>Questionnaire 3</strong><br>
                            <small>Additional Assessment</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div style="width:100%;" class="tab-content active" id="q1">
                        <div class="card">
                            <h3>Questionnaire 1: Nutritional Assessment and Quality of Life <div class="language-switcher"
                                    style="display:flex;gap:8px;justify-content:center;margin-top:8px;">
                                    <a href="?action=start_questionnaire&lang=en"
                                        class="lang-btn <?= ($_REQUEST['lang'] ?? 'en') === 'en' ? 'active' : '' ?>">EN</a>
                                    <a href="?action=start_questionnaire&lang=hi"
                                        class="lang-btn <?= ($_REQUEST['lang'] ?? 'hi') === 'hi' ? 'active' : '' ?>">HI</a>
                                </div>
                            </h3>
                            <form method="post">
                                <input type="hidden" name="action" value="submit_answers">
                                <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
                                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                                <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">
                                <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
                                <input type="hidden" name="patient_ref_id"
                                    value="<?php echo htmlspecialchars($patient_ref_id); ?>">
                                <input type="hidden" name="questionnaire_id" value="1">
                                <?= render_quest($question_texts, $likert_labels, $_REQUEST['lang'] ?? 'en'); ?>
                                <div style="text-align:right;margin-top:6px"><button type="submit" class="submit q1">Submit
                                        Assessment</button></div>
                            </form>
                        </div>
                    </div>
                    <div style="width:100%;" class="tab-content" id="q2">
                        <div class="card">
                            <h3>Questionnaire 2: CNAQ Appetite Questionnaire</h3>
                            <form method="post">
                                <input type="hidden" name="action" value="submit_cnaq_answers">
                                <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
                                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                                <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">
                                <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
                                <input type="hidden" name="patient_ref_id"
                                    value="<?php echo htmlspecialchars($patient_ref_id); ?>">
                                <input type="hidden" name="questionnaire_id" value="2">
                                <?= render_quest2($quest2, $opt2); ?>
                                <div style="text-align:right;margin-top:6px"><button type="submit" class="submit q2">Submit
                                        Assessment 2</button></div>
                            </form>
                        </div>
                    </div>
                    <div style="width:100%;" class="tab-content" id="q3">
                        <div class="card">
                            <h3>
                                <div class="language-switcher"
                                    style="display:flex;gap:8px;justify-content:center;margin-top:8px;">
                                    <a href="?action=start_questionnaire&lang=en"
                                        class="lang-btn <?= ($_REQUEST['lang'] ?? 'en') === 'en' ? 'active' : '' ?>">EN</a>
                                    <a href="?action=start_questionnaire&lang=hi"
                                        class="lang-btn <?= ($_REQUEST['lang'] ?? 'hi') === 'hi' ? 'active' : '' ?>">HI</a>
                                </div>
                            </h3>
                            <?php //if(isset($_GET['lang']) && $_GET['lang'] === 'hi'): ?>
                            <div>
                                <h2 style="text-align:center;"> संक्षिप्त स्वरूप नेपियन डिस्पेप्सिया इंडेक्स </h2>
                                <h3 style="text-align:center;"> एसएफ - एनडीआई® </h3>
                                <p>
                                    इस अनुसंधान में हमारी मदद करने के लिए आपका धन्यवाद। इस प्रश्नावली में, आपके पेट की समस्याओं
                                    के बारे में तथा वे किस तरह
                                    से आप व आपके जीवन को प्रभावित करती हैं, इस बारे में विस्तृत प्रश्न दिए गए हैं।
                                    कुछ प्रश्न एकदम निजी हैं,लेकिन आप द्वारा दी जाने वाली जानकारी को गोपनीय और संवेदनशील मानते
                                    हुए व्यवहार
                                    किया जाएगा।
                                </p>
                                <img src="/qpoc/assets/images/questionnaire3.png" alt="Nepean Dyspepsia Index"
                                    style="width:100%;max-width:400px;display:block;margin:0 auto 12px auto;">
                            </div>

                            <div>
                                <p>
                                    नीचे दी गई तालिका में, कृपया पिछले दो सप्ताहों के दौरान आपको हुई पेट की किन्हीं समस्याओं की
                                    आवृत्ति , तीव्रता और परेशानी
                                    दशााने के लिए संख्याएं लिखें । सामने के पेज पर दिया रेखाचित्र आपका "ऊपरी पेट" दर्शाता है -
                                    कृपया आपके "ऊपरी पेट" की
                                    समस्याओं के बारे में उत्तर देते समय यह रेखाचित्र देखें।
                                </p>

                                <div id="table">
                                    <form method="post">
                                        <table cellpadding="8" cellspacing="0" border="1"
                                            style="width:100%;border-collapse:collapse;text-align:left;">
                                            <thead>
                                                <tr>
                                                    <th>पिछले दो सप्ताहों के दौरान, क्या आपको पेट की इनमें से कोई समस्या हुई है?
                                                    </th>
                                                    <th>आपको यह प्रायः कितनी बार हुई? <br>
                                                        1 = बिल्कुल नहीं <br>
                                                        2 = एक से चार दिन <br>
                                                        3 = पांच से आठ दिन <br>
                                                        4 = नौ से बारह दिन <br>
                                                        5 = हर दिन / लगभग हर दिन
                                                    </th>
                                                    <th>अगर आपको यह समस्या हुई, तो यह प्रायः कितनी तीव्र थी? <br>
                                                        1 = बिल्कुल नहीं <br>
                                                        2 = बहुत मामूली <br>
                                                        3 = मामूली <br>
                                                        4 = मध्यम <br>
                                                        5 = गंभीर <br>
                                                        6 = बहुत गंभीर
                                                    </th>
                                                    <th>
                                                        अगर आपको यह समस्या हुई, तो यह कितनी परेशानी भरी थी? <br>
                                                        1 = बिल्कुल नहीं <br>
                                                        2 = थोड़ा सा <br>
                                                        3 = मध्यम <br>
                                                        4 = कुछ अधिक <br>
                                                        5 = अत्यधिक
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>ऊपरी पेट में दर्द या पीड़ा</td>
                                                    <td>
                                                        <input type="number" name="q3_t1" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t2" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t3" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ऊपरी पेट में असुविधा</td>
                                                    <td>
                                                        <input type="number" name="q3_t4" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t5" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t6" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ऊपरी पेट में जलन की अनुभूति</td>
                                                    <td>
                                                        <input type="number" name="q3_t7" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t8" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t9" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>सीने में जलन की अनुभूति (हार्टबर्न)</td>
                                                    <td>
                                                        <input type="number" name="q3_t10" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t11" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t12" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ऊपरी पेट में ऐंठन</td>
                                                    <td>
                                                        <input type="number" name="q3_t13" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t14" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t15" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>सीने में दर्द या पीड़ा</td>
                                                    <td>
                                                        <input type="number" name="q3_t16" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t17" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t18" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>नियमित खाना पूरा खाने में असमर्थता</td>
                                                    <td>
                                                        <input type="number" name="q3_t19" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t20" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t21" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>आपके मुँह या गले में आ जाने वाला, कड़वे/खट्टे स्वाद वाला द्रव/पानी</td>
                                                    <td>
                                                        <input type="number" name="q3_t22" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t23" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t24" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>खाने के बाद पेट बहुत भरा लगना या पाचन धीमा होना</td>
                                                    <td>
                                                        <input type="number" name="q3_t25" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t26" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t27" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ऊपरी पेट में दबाव</td>
                                                    <td>
                                                        <input type="number" name="q3_t28" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t29" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t30" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>ऊपरी पेट का फूलना</td>
                                                    <td>
                                                        <input type="number" name="q3_t31" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t32" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t33" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>जी मिचलाना</td>
                                                    <td>
                                                        <input type="number" name="q3_t34" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t35" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t36" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>बर्पिंग/डकार लेना </td>
                                                    <td>
                                                        <input type="number" name="q3_t37" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t38" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t39" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>वमन / उल्टी</td>
                                                    <td>
                                                        <input type="number" name="q3_t40" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t41" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t42" min="1" max="5">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>साँस की बदबू</td>
                                                    <td>
                                                        <input type="number" name="q3_t43" min="1" max="5">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t44" min="1" max="6">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="q3_t45" min="1" max="5">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                </div>
                            </div>
                            <?php //else: ?>
                            <?php //endif; ?>
                            <input type="hidden" name="action" value="submit_additional_answers">
                            <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                            <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">
                            <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
                            <input type="hidden" name="patient_ref_id" value="<?php echo htmlspecialchars($patient_ref_id); ?>">
                            <input type="hidden" name="questionnaire_id" value="3">
                            <?= render_quest3($quest3, $opt3, $_REQUEST['lang'] ?? 'hi'); ?>
                            <div style="text-align:right;margin-top:6px"><button type="submit" class="submit q3">Submit
                                    Assessment 3</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function showTab(tabId, clickedCard) {
                    // Hide all tab contents
                    const allTabs = document.querySelectorAll('.tab-content');
                    allTabs.forEach(tab => tab.classList.remove('active'));

                    // Remove active class from all tab cards
                    const allCards = document.querySelectorAll('.tab-card');
                    allCards.forEach(card => card.classList.remove('active'));

                    // Show selected tab content
                    document.getElementById(tabId).classList.add('active');

                    // Add active class to clicked card
                    clickedCard.classList.add('active');
                }

                <?php if (!empty($_POST['resume'])): ?>
                    showTab("<?= $_POST['resume'] ?>", 
                        document.querySelector('[onclick="showTab(\'<?= $_POST['resume'] ?>\', this)"]')
                    );
                <?php endif; ?>

                <?php if (!empty($resume_tab)): ?>
                document.addEventListener('DOMContentLoaded', function () {
                    const card = document.querySelector('[onclick="showTab(\'<?= $resume_tab ?>\', this)"]');
                    if (card) {
                        showTab('<?= $resume_tab ?>', card);
                    }
                });
                <?php endif; ?>
            </script>
        </body>

        </html>
        <?php
        exit;
    }
}

// 4. Process Answers
if ($action === 'submit_answers' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $respondent_name = trim($_POST['name'] ?? '');
    $respondent_email = trim($_POST['email'] ?? '');
    $respondent_age = isset($_POST['age']) ? (int) $_POST['age'] : null;
    $respondent_gender = trim($_POST['gender'] ?? '');
    $patient_ref_id = trim($_POST['patient_ref_id'] ?? '');

    $answers = [];
    for ($i = 1; $i <= 26; $i++) {
        $k = "q{$i}";
        if (!isset($_POST[$k]))
            die("Missing answer for {$k}.");
        $v = (int) $_POST[$k];
        $answers[$k] = $v;
    }

    // Calculations
    $cat_raw = ['cat1' => 0, 'cat2' => 0, 'cat3' => 0, 'cat4' => 0];
    foreach ($answers as $qk => $val) {
        $num = (int) substr($qk, 1);
        $cat = $cat_map[$num];
        $cat_raw[$cat] += $val;
    }
    $cat_pct = [];
    $total_raw = 0;
    $total_max = 0;
    foreach ($categories as $catKey => $ci) {
        $raw = $cat_raw[$catKey];
        $max = $ci['max'];
        $pct = $max > 0 ? round(($raw / $max) * 100, 2) : 0.00;
        $cat_pct[$catKey] = $pct;
        $total_raw += $raw;
        $total_max += $max;
    }
    $total_pct = $total_max > 0 ? round(($total_raw / $total_max) * 100, 2) : 0.00;

    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("INSERT INTO responses_q1
            (respondent_name, respondent_email, respondent_age, respondent_gender, patient_ref_id, user_id, answers, cat1_raw, cat2_raw, cat3_raw, cat4_raw, cat1_pct, cat2_pct, cat3_pct, cat4_pct, total_raw, total_pct)
            VALUES (:name, :email, :age, :gender, :ref, :uid, :answers, :c1r, :c2r, :c3r, :c4r, :c1p, :c2p, :c3p, :c4p, :tr, :tp)");
        $stmt->execute([
            ':name' => $respondent_name,
            ':email' => $respondent_email,
            ':age' => $respondent_age,
            ':gender' => $respondent_gender,
            ':ref' => $patient_ref_id,
            ':uid' => $currentUserId,
            ':answers' => json_encode($answers),
            ':c1r' => $cat_raw['cat1'],
            ':c2r' => $cat_raw['cat2'],
            ':c3r' => $cat_raw['cat3'],
            ':c4r' => $cat_raw['cat4'],
            ':c1p' => $cat_pct['cat1'],
            ':c2p' => $cat_pct['cat2'],
            ':c3p' => $cat_pct['cat3'],
            ':c4p' => $cat_pct['cat4'],
            ':tr' => $total_raw,
            ':tp' => $total_pct
        ]);
        $savedId = $pdo->lastInsertId();
        header("Location: ?action=view_report&id=$savedId");
        exit;
    } catch (PDOException $e) {
        die("DB Error: " . $e->getMessage());
    }
}

if ($action === 'submit_cnaq_answers' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $respondent_name = trim($_POST['name'] ?? '');
    $respondent_email = trim($_POST['email'] ?? '');
    $respondent_age = isset($_POST['age']) ? (int) $_POST['age'] : null;
    $respondent_gender = trim($_POST['gender'] ?? '');
    $patient_ref_id = trim($_POST['patient_ref_id'] ?? '');

    $answers = [];
    for ($i = 1; $i <= 8; $i++) {
        $k = "q2_{$i}";
        if (!isset($_POST[$k]))
            die("Missing answer for {$k}.");
        $v = (int) $_POST[$k];
        $answers[$k] = $v;
    }


    $total_raw = 0;
    $total_max = 0;
    foreach ($answers as $key => $val) {

        $max = 5; // Each question max is 5
        $raw = $val;
        $total_raw += $raw;
        $total_max += $max;
    }
    $total_pct = $total_max > 0 ? round(($total_raw / $total_max) * 100, 2) : 0.00;

    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("INSERT INTO responses_q2
            (respondent_name, respondent_email, respondent_age, respondent_gender, patient_ref_id, user_id, answers, total_raw, total_pct)
            VALUES (:name, :email, :age, :gender, :ref, :uid, :answers, :tr, :tp)");
        $stmt->execute([
            ':name' => $respondent_name,
            ':email' => $respondent_email,
            ':age' => $respondent_age,
            ':gender' => $respondent_gender,
            ':ref' => $patient_ref_id,
            ':uid' => $currentUserId,
            ':answers' => json_encode($answers),
            ':tr' => $total_raw,
            ':tp' => $total_pct
        ]);
        $savedId = $pdo->lastInsertId();
        header("Location: ?action=view_report_q2&id=$savedId");
        exit;
    } catch (PDOException $e) {
        die("DB Error: " . $e->getMessage());
    }
}

if ($action === 'submit_additional_answers' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);

    // OPTION BASED
    $opt_raw = 0;
    $opt_answers = [];

    foreach ($quest3 as $i => $q) {
        $val = (int) $_POST["q3_$i"];
        $opt_answers["q3_$i"] = $val;

        $optionCount = count($opt3[$i]['en']);
        if ($optionCount === 6 && $val === 5) {
            $opt_raw += 2; // Not applicable
        } else {
            $opt_raw += ($val + 1);
        }
    }

    // TABLE BASED
    $table_raw = 0;
    $table_answers = [];

    for ($i = 1; $i <= 45; $i++) {
        $v = (int) $_POST["q3_t$i"];
        $table_answers["q3_t$i"] = $v;

        if ($i % 3 === 2) {
            $table_raw += ($v * 2); // severity
        } else {
            $table_raw += $v;
        }
    }

    $total_raw = $opt_raw + $table_raw;
    $total_max = 100 + (45 * 6);
    $total_pct = round(($total_raw / $total_max) * 100, 2);

    $stmt = $pdo->prepare("
        INSERT INTO responses_q3
        (respondent_name, respondent_email, respondent_age, respondent_gender,
         patient_ref_id, user_id,
         option_answers, table_answers,
         option_raw, table_raw, total_raw, total_pct)
        VALUES
        (:n,:e,:a,:g,:ref,:uid,:oa,:ta,:or,:tr,:tot,:pct)
    ");

    $stmt->execute([
        ':n' => $_POST['name'],
        ':e' => $_POST['email'],
        ':a' => $_POST['age'],
        ':g' => $_POST['gender'],
        ':ref' => $_POST['patient_ref_id'],
        ':uid' => $currentUserId,
        ':oa' => json_encode($opt_answers),
        ':ta' => json_encode($table_answers),
        ':or' => $opt_raw,
        ':tr' => $table_raw,
        ':tot' => $total_raw,
        ':pct' => $total_pct
    ]);

    header("Location:?action=view_report_q3&id=" . $pdo->lastInsertId());
    exit;
}


// 5. Delete Response
if ($action === 'delete_response' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        if ($currentUserRole === 'admin') {
            $stmt = $pdo->prepare("DELETE FROM responses_q1 WHERE id = :id");
            $stmt->execute([':id' => (int) $_POST['id']]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM responses_q1 WHERE id = :id AND user_id = :uid");
            $stmt->execute([':id' => (int) $_POST['id'], ':uid' => $currentUserId]);
        }
        header("Location: ?");
        exit;
    } catch (PDOException $e) {
        die("DB Error: " . $e->getMessage());
    }
}

// 6. Edit Response (PI Only for now, as answers are complex to re-populate without huge code)
if ($action === 'edit_response' && isset($_GET['id'])) {
    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM responses_q1 WHERE id = :id");
        $stmt->execute([':id' => (int) $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || ($currentUserRole === 'user' && $row['user_id'] != $currentUserId)) {
            die("Access Denied or Not Found");
        }

        // Handle Update
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $age = $_POST['age'];
            $gender = $_POST['gender'];

            $upd = $pdo->prepare("UPDATE responses_q1 SET respondent_name=:n, respondent_email=:e, respondent_age=:a, respondent_gender=:g WHERE id=:id");
            $upd->execute([':n' => $name, ':e' => $email, ':a' => $age, ':g' => $gender, ':id' => $row['id']]);
            header("Location: ?");
            exit;
        }

    } catch (PDOException $e) {
        die("DB Error");
    }
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Edit Patient</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f6f9fb;
                padding: 20px
            }

            .card {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05)
            }

            input,
            select {
                width: 100%;
                padding: 10px;
                margin: 5px 0 15px;
                border: 1px solid #ddd;
                border-radius: 4px;
                box-sizing: border-box
            }

            .btn {
                padding: 10px 20px;
                background: #0ea5a4;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer
            }
        </style>
    </head>

    <body>
        <div class="card">
            <h2>Edit Patient Info</h2>
            <form method="post">
                <label>Name</label><input type="text" name="name"
                    value="<?php echo htmlspecialchars($row['respondent_name']); ?>" required>
                <label>Email</label><input type="email" name="email"
                    value="<?php echo htmlspecialchars($row['respondent_email']); ?>">
                <label>Age</label><input type="number" name="age"
                    value="<?php echo htmlspecialchars($row['respondent_age']); ?>" required>
                <label>Gender</label><select name="gender">
                    <option value="Male" <?php if ($row['respondent_gender'] == 'Male')
                        echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if ($row['respondent_gender'] == 'Female')
                        echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if ($row['respondent_gender'] == 'Other')
                        echo 'selected'; ?>>Other</option>
                </select>
                <button type="submit" class="btn">Update</button>
            </form>
            <p><a class="btn" href="?action=start_questionnaire">Continue Questionnaire</a></p>
            <p><a href="?">Cancel</a></p>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// 7. Export CSV
if ($action === 'export_csv') {
    $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);

    // Re-use filter logic
    $search = trim($_GET['search'] ?? '');
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';

    $query = "SELECT * FROM responses_q1";
    $whereClauses = [];
    $params = [];

    if ($currentUserRole === 'user') {
        $whereClauses[] = "user_id = :uid";
        $params[':uid'] = $currentUserId;
    }

    if ($search) {
        $whereClauses[] = "(respondent_name LIKE :s OR patient_ref_id LIKE :s)";
        $params[':s'] = "%$search%";
    }
    if ($start_date) {
        $whereClauses[] = "created_at >= :sd";
        $params[':sd'] = "$start_date 00:00:00";
    }
    if ($end_date) {
        $whereClauses[] = "created_at <= :ed";
        $params[':ed'] = "$end_date 23:59:59";
    }

    if (!empty($whereClauses)) {
        $query .= " WHERE " . implode(' AND ', $whereClauses);
    }
    $query .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=export_' . date('YmdHis') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'User ID', 'Ref ID', 'Name', 'Email', 'Age', 'Gender', 'Cat1', 'Cat2', 'Cat3', 'Cat4', 'Total %', 'Date']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['user_id'],
            $r['patient_ref_id'],
            $r['respondent_name'],
            $r['respondent_email'],
            $r['respondent_age'],
            $r['respondent_gender'],
            $r['cat1_pct'],
            $r['cat2_pct'],
            $r['cat3_pct'],
            $r['cat4_pct'],
            $r['total_pct'],
            $r['created_at']
        ]);
    }
    fclose($out);
    exit;
}

// 8. View Report

// Report for Questionnaire 1

if ($action === 'view_report' && isset($_GET['id'])) {
    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM responses_q1 WHERE id = :id");
        $stmt->execute([':id' => (int) $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Access Check: Admin can see all, User can see own
            if ($currentUserRole === 'user' && $row['user_id'] != $currentUserId) {
                die("Access Denied");
            }
        } else {
            die("Not found.");
        }
    } catch (PDOException $e) {
        die("DB Error");
    }

    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report - <?php echo htmlspecialchars($row['patient_ref_id']); ?></title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: #f4f7f6;
                margin: 0;
                padding: 20px;
                color: #333
            }

            .report-card {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
                overflow: hidden
            }

            .report-header {
                background: linear-gradient(135deg, #0ea5a4, #20c997);
                color: white;
                padding: 30px;
                text-align: center
            }

            .report-body {
                padding: 30px
            }

            .score-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px
            }

            .score-box {
                padding: 15px;
                border: 1px solid #eee;
                border-radius: 12px;
                background: #fafbfc
            }

            .score-label {
                display: flex;
                justify-content: space-between;
                font-weight: 600
            }

            .progress-bg {
                background: #e9ecef;
                height: 8px;
                border-radius: 4px;
                overflow: hidden;
                margin-top: 8px
            }

            .progress-bar {
                height: 100%;
                background: #0ea5a4;
                border-radius: 4px
            }

            .actions {
                margin-top: 30px;
                text-align: center;
                display: flex;
                gap: 10px;
                justify-content: center
            }

            .btn {
                padding: 10px 20px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block
            }

            .btn-primary {
                background: #0ea5a4;
                color: white
            }

            .btn-secondary {
                background: #e9ecef;
                color: #495057
            }

            @media print {
                .report-header {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact
                }

                .actions {
                    display: none
                }
            }
        </style>
    </head>

    <body>
        <div class="report-card">
            <div class="report-header">
                <h1>Health Report</h1>
                <div style="opacity:0.9">ID: <?php echo htmlspecialchars($row['patient_ref_id']); ?></div>
            </div>
            <div class="report-body">
                <div
                    style="display:flex;justify-content:space-between;margin-bottom:30px;border-bottom:1px solid #eee;padding-bottom:15px;flex-wrap:wrap;gap:15px">
                    <div>Name: <strong><?php echo htmlspecialchars($row['respondent_name']); ?></strong></div>
                    <div>Age: <strong><?php echo htmlspecialchars($row['respondent_age']); ?></strong></div>
                    <div>Gender: <strong><?php echo htmlspecialchars($row['respondent_gender']); ?></strong></div>
                    <div>Date: <strong><?php echo date('M d, Y', strtotime($row['created_at'])); ?></strong></div>
                </div>
                <div class="score-grid">
                    <?php foreach ($categories as $ck => $ci):
                        $pct = $row[$ck . '_pct']; ?>
                        <div class="score-box">
                            <div class="score-label"><span><?php echo $ci['label']; ?></span><span
                                    style="color:#0ea5a4"><?php echo number_format($pct, 1); ?>%</span></div>
                            <div class="progress-bg">
                                <div class="progress-bar" style="width:<?php echo $pct; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align:center;margin-top:30px;padding:20px;background:#f0fdfa;border-radius:12px">
                    <div style="color:#0f766e;font-weight:600">Overall Score</div>
                    <div style="font-size:2.5rem;font-weight:800;color:#0ea5a4">
                        <?php echo number_format($row['total_pct'], 1); ?>%</div>
                </div>
                <div class="actions">
                    <a href="javascript:window.print()" class="btn btn-secondary">Print</a>
                    <a href="?" class="btn btn-primary">Dashboard</a>
                </div>
            </div>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// Report for Questionnaire 2

if ($action === 'view_report_q2' && isset($_GET['id'])) {
    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM responses_q2 WHERE id = :id");
        $stmt->execute([':id' => (int) $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Access Check: Admin can see all, User can see own
            if ($currentUserRole === 'user' && $row['user_id'] != $currentUserId) {
                die("Access Denied");
            }
        } else {
            die("Not found.");
        }
    } catch (PDOException $e) {
        die("DB Error");
    }
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report - <?php echo htmlspecialchars($row['patient_ref_id']); ?></title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: #f4f7f6;
                margin: 0;
                padding: 20px;
                color: #333
            }

            .report-card {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
                overflow: hidden
            }

            .report-header {
                background: linear-gradient(135deg, #0ea5a4, #20c997);
                color: white;
                padding: 30px;
                text-align: center
            }

            .report-body {
                padding: 30px
            }

            .score-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px
            }

            .score-box {
                padding: 15px;
                border: 1px solid #eee;
                border-radius: 12px;
                background: #fafbfc
            }

            .score-label {
                display: flex;
                justify-content: space-between;
                font-weight: 600
            }

            .progress-bg {
                background: #e9ecef;
                height: 8px;
                border-radius: 4px;
                overflow: hidden;
                margin-top: 8px
            }

            .progress-bar {
                height: 100%;
                background: #0ea5a4;
                border-radius: 4px
            }

            .actions {
                margin-top: 30px;
                text-align: center;
                display: flex;
                gap: 10px;
                justify-content: center
            }

            .btn {
                padding: 10px 20px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block
            }

            .btn-primary {
                background: #0ea5a4;
                color: white
            }

            .btn-secondary {
                background: #e9ecef;
                color: #495057
            }

            @media print {
                .report-header {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact
                }

                .actions {
                    display: none
                }
            }
        </style>
    </head>

    <body>
        <div class="report-card">
            <div class="report-header">
                <h1>Health Report</h1>
                <div style="opacity:0.9">ID: <?php echo htmlspecialchars($row['patient_ref_id']); ?></div>
            </div>
            <div class="report-body">
                <div
                    style="display:flex;justify-content:space-between;margin-bottom:30px;border-bottom:1px solid #eee;padding-bottom:15px;flex-wrap:wrap;gap:15px">
                    <div>Name: <strong><?php echo htmlspecialchars($row['respondent_name']); ?></strong></div>
                    <div>Age: <strong><?php echo htmlspecialchars($row['respondent_age']); ?></strong></div>
                    <div>Gender: <strong><?php echo htmlspecialchars($row['respondent_gender']); ?></strong></div>
                    <div>Date: <strong><?php echo date('M d, Y', strtotime($row['created_at'])); ?></strong></div>
                </div>
                <div style="text-align:center;margin-top:30px;padding:20px;background:#f0fdfa;border-radius:12px">
                    <div style="color:#0f766e;font-weight:600">Overall Score</div>
                    <div style="font-size:2.5rem;font-weight:800;color:#0ea5a4">
                        <?php echo number_format($row['total_raw'], 1); ?></div>
                </div>
                <div style="text-align:center;margin-top:30px;padding:20px;background:#f0fdfa;border-radius:12px">
                    <div style="color:#0f766e;font-weight:300">Output:</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#0ea5a4">
                        <?php if ($row['total_raw'] >= 8 && $row['total_raw'] <= 16): ?>
                            <?php echo "The CNAQ score is " . $row['total_raw'] . " The patient is at risk for anorexia and needs nutrition counseling."; ?>
                        <?php elseif ($row['total_raw'] >= 17 && $row['total_raw'] <= 28): ?>
                            <?php echo "The CNAQ score is " . $row['total_raw'] . " The patient needs frequent reassessment."; ?>
                        <?php else: ?>
                            <?php echo "The CNAQ score is " . $row['total_raw'] . " The patient is not at risk at this time."; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="actions">
                    <a href="javascript:window.print()" class="btn btn-secondary">Print</a>
                    <a href="?" class="btn btn-primary">Dashboard</a>
                </div>
            </div>
        </div>
    </body>

    </html>
    <?php
    exit;
}

// Report for Questionnaire 3 can be added here similarly

if ($action === 'view_report_q3' && isset($_GET['id'])) {
    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM responses_q3 WHERE id = :id");
        $stmt->execute([':id' => (int) $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Access Check: Admin can see all, User can see own
            if ($currentUserRole === 'user' && $row['user_id'] != $currentUserId) {
                die("Access Denied");
            }
        } else {
            die("Not found.");
        }
    } catch (PDOException $e) {
        die("DB Error");
    }
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report - <?php echo htmlspecialchars($row['patient_ref_id']); ?></title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: #f4f7f6;
                margin: 0;
                padding: 20px;
                color: #333
            }

            .report-card {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
                overflow: hidden
            }

            .report-header {
                background: linear-gradient(135deg, #0ea5a4, #20c997);
                color: white;
                padding: 30px;
                text-align: center
            }

            .report-body {
                padding: 30px
            }

            .actions {
                margin-top: 30px;
                text-align: center;
                display: flex;
                gap: 10px;
                justify-content: center
            }

            .btn {
                padding: 10px 20px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block
            }

            .btn-primary {
                background: #0ea5a4;
                color: white
            }

            .btn-secondary {
                background: #e9ecef;
                color: #495057
            }

            @media print {
                .report-header {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact
                }

                .actions {
                    display: none
                }
            }
        </style>
    </head>

    <body>
        <div class="report-card">
            <div class="report-header">
                <h1>Health Report</h1>
                <div style="opacity:0.9">ID: <?php echo htmlspecialchars($row['patient_ref_id']); ?></div>
            </div>
        </div>
        <div class="report-body">
            <div
                style="display:flex;justify-content:space-between;margin-bottom:30px;border-bottom:1px solid #eee;padding-bottom:15px;flex-wrap:wrap;gap:15px">
                <div>Name: <strong><?php echo htmlspecialchars($row['respondent_name']); ?></strong></div>
                <div>Age: <strong><?php echo htmlspecialchars($row['respondent_age']); ?></strong></div>
                <div>Gender: <strong><?php echo htmlspecialchars($row['respondent_gender']); ?></strong></div>
                <div>Date: <strong><?php echo date('M d, Y', strtotime($row['created_at'])); ?></strong></div>
            </div>
            <div style="text-align:center;margin-top:30px;padding:20px;background:#f0fdfa;border-radius:12px">
                <div style="color:#0f766e;font-weight:600">Overall Score</div>
                <div style="font-size:2.5rem;font-weight:800;color:#0ea5a4">
                    <?php echo number_format($row['total_raw'], 1); ?></div>
            </div>
            <div class="actions">
                <a href="javascript:window.print()" class="btn btn-secondary">Print</a>
                <a href="?" class="btn btn-primary">Dashboard</a>
            </div>
        </div>
    </body>

    </html>

    <?php
    exit;
}

if ($action === 'final_report' && isset($_GET['ref'])) {

    $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
    $ref = $_GET['ref'];

    $q1 = $pdo->prepare("SELECT * FROM responses_q1 WHERE patient_ref_id=?");
    $q2 = $pdo->prepare("SELECT * FROM responses_q2 WHERE patient_ref_id=?");
    $q3 = $pdo->prepare("SELECT * FROM responses_q3 WHERE patient_ref_id=?");

    $q1->execute([$ref]);
    $q2->execute([$ref]);
    $q3->execute([$ref]);

    $r1 = $q1->fetch(PDO::FETCH_ASSOC);
    $r2 = $q2->fetch(PDO::FETCH_ASSOC);
    $r3 = $q3->fetch(PDO::FETCH_ASSOC);

    if (!$r1 || !$r2 || !$r3)
        die("Incomplete Assessment");

    if ($currentUserRole === 'user' && $r1['user_id'] != $currentUserId) {
        die("Access denied");
    }

    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Final Health Report</title>
        <style>
            body {
                font-family: Inter, Arial;
                background: #f4f7f6;
                padding: 20px
            }

            .card {
                max-width: 900px;
                margin: auto;
                background: white;
                border-radius: 14px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, .06)
            }

            .header {
                background: linear-gradient(135deg, #0ea5a4, #20c997);
                color: white;
                padding: 30px;
                text-align: center;
                border-radius: 14px 14px 0 0
            }

            .section {
                padding: 25px;
                border-bottom: 1px solid #eee
            }

            .section h3 {
                margin-top: 0;
                color: #0f766e
            }

            .score {
                font-size: 2rem;
                font-weight: 800;
                color: #0ea5a4
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 15px
            }

            .actions {
                text-align: center;
                padding: 20px
            }

            @media print {
                .actions {
                    display: none
                }
            }
        </style>
    </head>

    <body>

        <div class="card">
            <div class="header">
                <h1>Combined Health Assessment Report</h1>
                <div>Patient ID: <?= htmlspecialchars($ref) ?></div>
            </div>

            <div class="section">
                <strong>Name:</strong> <?= htmlspecialchars($r1['respondent_name']) ?> |
                <strong>Age:</strong> <?= $r1['respondent_age'] ?> |
                <strong>Gender:</strong> <?= $r1['respondent_gender'] ?>
            </div>

            <div class="section">
                <h3>Questionnaire 1 – Agni Assessment</h3>
                <div class="grid">
                    <?php foreach ($categories as $k => $c): ?>
                        <div>
                            <?= $c['label'] ?>
                            <div class="score"><?= number_format($r1[$k . '_pct'], 1) ?>%</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="section">
                <h3>Questionnaire 2 – CNAQ Appetite Score</h3>
                <div class="score"><?= $r2['total_raw'] ?> / 40</div>
                <p>
                    <?php
                    if ($r2['total_raw'] <= 16)
                        echo "High risk – nutritional intervention required.";
                    elseif ($r2['total_raw'] <= 28)
                        echo "Moderate risk – reassessment advised.";
                    else
                        echo "Low risk – normal appetite.";
                    ?>
                </p>
            </div>

            <div class="section">
                <h3>Questionnaire 3 – Dyspepsia Index</h3>
                <div class="grid">
                    <div>Option Score<br><span class="score"><?= $r3['option_raw'] ?></span></div>
                    <div>Table Score<br><span class="score"><?= $r3['table_raw'] ?></span></div>
                    <div>Total Score<br><span class="score"><?= $r3['total_raw'] ?></span></div>
                </div>
            </div>

            <div class="section" style="text-align:center;background:#f0fdfa">
                <h3>Overall Combined Status</h3>
                <div class="score"><?= number_format($r3['total_pct'], 1) ?>%</div>
            </div>

            <div class="actions">
                <a href="javascript:window.print()" class="btn">Print</a>
                <a href="?" class="btn">Dashboard</a>
            </div>

        </div>
    </body>

    </html>
    <?php
    exit;
}

if ($action === 'resume_questionnaire' && isset($_GET['ref'])) {

    $pdo = connect_pdo($dbHost,$dbName,$dbUser,$dbPass);
    $ref = $_GET['ref'];

    $q1 = $pdo->prepare("SELECT * FROM responses_q1 WHERE patient_ref_id=?");
    $q1->execute([$ref]);
    $r1 = $q1->fetch(PDO::FETCH_ASSOC);

    if (!$r1) {
        die("Invalid patient");
    }

    if ($currentUserRole === 'user' && $r1['user_id'] != $currentUserId) {
        die("Access denied");
    }

    // Determine next questionnaire
    $hasQ2 = $pdo->prepare("SELECT id FROM responses_q2 WHERE patient_ref_id=?");
    $hasQ3 = $pdo->prepare("SELECT id FROM responses_q3 WHERE patient_ref_id=?");

    $hasQ2->execute([$ref]);
    $hasQ3->execute([$ref]);

    if (!$hasQ2->fetch()) {
        $next = 'q2';
    } elseif (!$hasQ3->fetch()) {
        $next = 'q3';
    } else {
        header("Location:?action=final_report&ref=".$ref);
        exit;
    }

    // STORE CONTEXT IN SESSION
    $_SESSION['resume_patient'] = [
        'patient_ref_id' => $ref,
        'name'   => $r1['respondent_name'],
        'email'  => $r1['respondent_email'],
        'age'    => $r1['respondent_age'],
        'gender' => $r1['respondent_gender'],
        'resume_tab' => $next
    ];

    // HARD REDIRECT
    header("Location:?action=start_questionnaire");
    exit;
}




// ---------------- DEFAULT: DASHBOARD ----------------
// Default action is dashboard
$pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);

// Prepare Dashboard Data (for Admin or User)
$search = trim($_GET['search'] ?? '');
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$query = "
SELECT 
    q1.patient_ref_id,
    q1.respondent_name,
    q1.created_at,
    q1.user_id,

    q1.id AS q1_done,
    q2.id AS q2_done,
    q3.id AS q3_done,

    q1.total_pct AS q1_pct,
    q2.total_raw AS q2_score,
    q3.total_raw AS q3_score

FROM responses_q1 q1
LEFT JOIN responses_q2 q2 ON q1.patient_ref_id = q2.patient_ref_id
LEFT JOIN responses_q3 q3 ON q1.patient_ref_id = q3.patient_ref_id
";

$where = [];
$params = [];

if ($currentUserRole === 'user') {
    $where[] = "q1.user_id = :uid";
    $params[':uid'] = $currentUserId;
}

if ($search) {
    $where[] = "(q1.respondent_name LIKE :s OR q1.patient_ref_id LIKE :s)";
    $params[':s'] = "%$search%";
}

if ($where) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY q1.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef4f6;
            margin: 0;
            padding: 0
        }

        header {
            background: linear-gradient(135deg, #0ea5a4, #4dd0c8);
            padding: 15px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .logo {
            height: 40px
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 15px
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #0ea5a4;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 0.9rem
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 0.8rem
        }

        .nav-links a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
            font-size: 0.9rem
        }
    </style>
</head>

<body>
    <header>
        <div style="display:flex;align-items:center;gap:10px">
            <img src="<?php echo htmlspecialchars($logoPath); ?>" class="logo" alt="logo">
            <div><strong>Dashboard</strong></div>
        </div>
        <div class="nav-links">
            <?php if ($currentUserRole === 'admin'): ?>
                <a href="?action=manage_users">Manage Users</a>
                <a href="?action=analytics">Analytics</a>
            <?php endif; ?>
            <a href="?logout=1">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
        </div>
    </header>

    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">
            <h2>Patients</h2>
            <div>
                <a href="?action=export_csv&search=<?php echo urlencode($search); ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>"
                    class="btn" style="background:#556bff">Export CSV</a>
                <a href="?action=new_patient" class="btn">+ New Patient</a>
            </div>
        </div>



        <div class="card" style="margin-bottom:20px">
            <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
                <input type="text" name="search" placeholder="Name or Ref ID"
                    value="<?php echo htmlspecialchars($search); ?>"
                    style="padding:8px;border:1px solid #ddd;border-radius:4px;width:auto;flex:1">
                <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>"
                    style="padding:8px;border:1px solid #ddd;border-radius:4px;width:auto">
                <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>"
                    style="padding:8px;border:1px solid #ddd;border-radius:4px;width:auto">
                <button type="submit" class="btn btn-sm">Filter</button>
                <?php if ($search || $start_date || $end_date): ?>
                    <a href="?" style="color:#666;text-decoration:none;font-size:0.9rem">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Ref ID</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Q1</th>
                        <th>Q2</th>
                        <th>Q3</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r):
                        $completed = ($r['q1_done'] && $r['q2_done'] && $r['q3_done']);
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['patient_ref_id']) ?></td>
                            <td><?= htmlspecialchars($r['respondent_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>

                            <td><?= $r['q1_done'] ? 'Completed' : 'Pending' ?></td>
                            <td><?= $r['q2_done'] ? 'Completed' : 'Pending' ?></td>
                            <td><?= $r['q3_done'] ? 'Completed' : 'Pending' ?></td>

                            <td>
                                <?php if ($completed): ?>
                                    <span style="color:green;font-weight:bold">Completed</span>
                                <?php else: ?>
                                    <span style="color:#d97706;font-weight:bold">Pending</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($completed): ?>
                                    <a href="?action=final_report&ref=<?= $r['patient_ref_id'] ?>" class="btn btn-sm">
                                        View Final Report
                                    </a>
                                <?php else: ?>
                                    <a href="?action=resume_questionnaire&ref=<?= $r['patient_ref_id'] ?>"
   class="btn btn-sm" style="background:#f59e0b">
   Continue
</a>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
            <?php if (count($rows) === 0)
                echo "<p style='padding:20px;text-align:center;color:#666'>No records found.</p>"; ?>
        </div>
    </div>
</body>

</html>