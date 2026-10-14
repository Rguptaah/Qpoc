<?php
$categories = [
    'cat1' => ['label' => 'Vishamagni', 'count' => 7, 'max' => 35],
    'cat2' => ['label' => 'Tikshnagni', 'count' => 5, 'max' => 25],
    'cat3' => ['label' => 'Mandagni', 'count' => 10, 'max' => 50],
    'cat4' => ['label' => 'Samagni', 'count' => 4, 'max' => 20],
];

$cat_map = [];
foreach ([1,4,5,6,9,11,18] as $n) { $cat_map[$n] = 'cat1'; }
foreach ([2,3,7,8,12] as $n) { $cat_map[$n] = 'cat2'; }
foreach ([13,14,15,16,17,19,20,21,22,23] as $n) { $cat_map[$n] = 'cat3'; }
foreach ([10,24,25,26] as $n) { $cat_map[$n] = 'cat4'; }

$question_texts = [
  1  => ['en'=>"I feel energetic and able to complete daily tasks without excessive fatigue.", 'hi'=>"मैं ऊर्जावान महसूस करता/करती हूँ और अत्यधिक थकान के बिना दैनिक कार्य पूरे कर सकता/सकती हूँ।"],
  2  => ['en'=>"I am satisfied with the quality of my sleep during the past month.", 'hi'=>"मैं पिछले महीने के दौरान अपनी नींद की गुणवत्ता से संतुष्ट हूँ।"],
  3  => ['en'=>"I can concentrate on tasks without being easily distracted.", 'hi'=>"मैं आसानी से विचलित हुए बिना कार्यों पर ध्यान केंद्रित कर सकता/सकती हूँ।"],
  4  => ['en'=>"I find it easy to maintain a balanced diet most days.", 'hi'=>"मुझे अधिकांश दिनों में संतुलित आहार बनाए रखना आसान लगता है।"],
  5  => ['en'=>"I feel comfortable with my current level of physical activity.", 'hi'=>"मैं अपनी वर्तमान शारीरिक गतिविधि के स्तर के साथ सहज महसूस करता/करती हूँ।"],
  6  => ['en'=>"I rarely experience sudden or unexplained mood swings.", 'hi'=>"मुझे शायद ही कभी अचानक या अस्पष्टीकृत मिजाज में बदलाव का अनुभव होता है।"],
  7  => ['en'=>"I can manage stress effectively in most situations.", 'hi'=>"मैं अधिकांश स्थितियों में तनाव को प्रभावी ढंग से प्रबंधित कर सकता/सकती हूँ।"],
  8  => ['en'=>"I have a reliable support network when I need help.", 'hi'=>"जब मुझे मदद की आवश्यकता होती है तो मेरे पास एक विश्वसनीय सहायता नेटवर्क होता है।"],
  9  => ['en'=>"I am generally satisfied with my weight and body composition.", 'hi'=>"मैं आम तौर पर अपने वजन और शारीरिक बनावट से संतुष्ट हूँ।"],
 10  => ['en'=>"I can complete physical tasks that require strength or endurance.", 'hi'=>"मैं शारीरिक कार्यों को पूरा कर सकता/सकती हूँ जिनके लिए ताकत या सहनशक्ति की आवश्यकता होती है।"],
 11  => ['en'=>"I rarely experience digestive discomfort such as bloating or pain.", 'hi'=>"मुझे शायद ही कभी सूजन या दर्द जैसी पाचन संबंधी परेशानी का अनुभव होता है।"],
 12  => ['en'=>"I drink enough water and stay properly hydrated during the day.", 'hi'=>"मैं दिन के दौरान पर्याप्त पानी पीता/पीती हूँ और हाइड्रेटेड रहता/रहती हूँ।"],
 13  => ['en'=>"I follow routines that help me stay organized and productive.", 'hi'=>"मैं उन दिनचर्या का पालन करता/करती हूँ जो मुझे व्यवस्थित और उत्पादक बने रहने में मदद करती हैं।"],
 14  => ['en'=>"I can control impulses that may negatively affect my health.", 'hi'=>"मैं उन आवेगों को नियंत्रित कर सकता/सकती हूँ जो मेरे स्वास्थ्य को नकारात्मक रूप से प्रभावित कर सकते हैं।"],
 15  => ['en'=>"I feel emotionally balanced and resilient to setbacks.", 'hi'=>"मैं भावनात्मक रूप से संतुलित और असफलताओं के प्रति लचीला महसूस करता/करती हूँ।"],
 16  => ['en'=>"I regularly engage in activities that promote mental well-being.", 'hi'=>"मैं नियमित रूप से उन गतिविधियों में संलग्न रहता/रहती हूँ जो मानसिक कल्याण को बढ़ावा देती हैं।"],
 17  => ['en'=>"I find it easy to fall asleep and wake up feeling refreshed.", 'hi'=>"मुझे सोना और तरोताजा महसूस करते हुए जागना आसान लगता है।"],
 18  => ['en'=>"I maintain good posture and ergonomics during my typical day.", 'hi'=>"मैं अपने सामान्य दिन के दौरान अच्छा आसन और एर्गोनॉमिक्स बनाए रखता/रखती हूँ।"],
 19  => ['en'=>"I limit my intake of highly processed or fast foods.", 'hi'=>"मैं अत्यधिक प्रसंस्कृत या फास्ट फूड का सेवन सीमित करता/करती हूँ।"],
 20  => ['en'=>"I feel confident in my ability to maintain personal hygiene routines.", 'hi'=>"मैं व्यक्तिगत स्वच्छता दिनचर्या बनाए रखने की अपनी क्षमता में आश्वस्त महसूस करता/करती हूँ।"],
 21  => ['en'=>"I avoid using substances in ways that may harm my health.", 'hi'=>"मैं ऐसे पदार्थों के उपयोग से बचता/बचती हूँ जो मेरे स्वास्थ्य को नुकसान पहुँचा सकते हैं।"],
 22  => ['en'=>"I follow medical advice and attend recommended health checkups.", 'hi'=>"मैं चिकित्सा सलाह का पालन करता/करती हूँ और अनुशंसित स्वास्थ्य जांच में भाग लेता/लेती हूँ।"],
 23  => ['en'=>"I feel that my breathing and respiratory health are good.", 'hi'=>"मुझे लगता है कि मेरी सांस और श्वसन स्वास्थ्य अच्छा है।"],
 24  => ['en'=>"I am able to talk clearly and express myself when needed.", 'hi'=>"मैं स्पष्ट रूप से बात करने और जरूरत पड़ने पर खुद को व्यक्त करने में सक्षम हूँ।"],
 25  => ['en'=>"I find it easy to adapt my routine when circumstances change.", 'hi'=>"परिस्थितियाँ बदलने पर मुझे अपनी दिनचर्या को अनुकूलित करना आसान लगता है।"],
 26  => ['en'=>"Overall, I consider my current health to be satisfactory.", 'hi'=>"कुल मिलाकर, मैं अपने वर्तमान स्वास्थ्य को संतोषजनक मानता/मानती हूँ।"]
];

$likert_labels = [
    1   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    2   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    3   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    4   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    5   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    6   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    7   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    8   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    9   => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    10  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    11  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    12  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    13  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    14  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    15  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    16  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    17  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    18  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    19  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    20  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    21  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    22  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    23  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    24  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    25  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']],
    26  => ['en'=>['Strongly disagree','Disagree','Neutral','Agree','Strongly agree'], 'hi'=>['दृढ़ता से असहमत','असहमत','तटस्थ','सहमत','दृढ़ता से सहमत']]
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
  1  => ['en'=>"Has your general emotional well-being been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं की वजह से आपका सामान्य भावनात्मक स्वास्थ्य बाधित रहा है?"],
  2  => ['en'=>"Have you been irritable, tense or frustrated in the last 2 weeks because of your stomach problems?", 'hi'=>"क्या अपने पेट की समस्याओं की वजह से आप पिछ्ले दो सप्ताहों के दौरान चिडचिड़े , तनावग्रस्त या व्याकुल रहे हैं?"],
  3  => ['en'=>"Has your ability to engage in things you usually do for fun (recreations, going out, hobbies, sports, etc.) been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान, आपके पेट की समस्याओं की वजह से काम करने की आपकी क्षमता बाधित रही है जो आप आमतौर से आनंद के लिए (मनोरंजन, बाहर जाना, शौक, खेलकूद आदि ) करते थे?"],
  4  => ['en'=>"Has your enjoyment of things you usually do for fun (recreations, going out, hobbies, sports, etc.) been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान, आपके पेट की समस्याओं की वजह से उन कामों में मिलने वाला आपका आनंद बाधित रहा है जो आप आमतौर से आनंद के लिए (मनोरंजन, बाहर जाना, शौक, खेलकूद आदि ) करते हैं?"],
  5  => ['en'=>"Has your ability to eat or drink (including when, what, and how much) been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपकी खाने या पीने की क्षमता (कब, क्या और कितनी को शामिल करते हुए) बाधित रही है?"],
  6  => ['en'=>"Has your enjoyment of eating and/or drinking been disturbed by your stomach problems in the last 2 weeks? (Please also include your appetite and how you feel after food or drink.)", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण खाने और/या पीने का आपका आनंद बाधित रहा है। (कृपया अपनी भूख और यह भी शामिल करें कि भोजन या पीने के बाद आप कैसा महसूस करते हैं"],
  7  => ['en'=>"Have you wondered whether you will always have these stomach problems, in the last 2 weeks?", 'hi'=>"क्या आपने पिछ्ले दो सप्ताहों के दौरान सोचा कि क्या आपको पेट की ये समस्याएं सदैव रहेंगी?"],
  8  => ['en'=>"Have you thought that your stomach problems might be due to a very serious illness (e.g. cancer or a heart problem), in the last 2 weeks?", 'hi'=>"पिछ्ले दो सप्ताहों के दौरान क्या आपने सोचा कि आपके पेट की समस्याएं, किसी बहुत गंभीर बीमारी (उदा. कैंसर या हृदय में समस्या) के कारण हो सकती हैं?"],
  9  => ['en'=>"Has your ability to work or study been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपकी कार्य या अध्ययन करने की क्षमता बाधित हुई है?"],
 10  => ['en'=>"Has your enjoyment of work or study been disturbed by your stomach problems in the last 2 weeks?", 'hi'=>"क्या पिछ्ले दो सप्ताहों के दौरान आपके पेट की समस्याओं के कारण आपके कार्य या अध्ययन का आनंद बाधित हुआ है?"],
 ];

 $opt3 = [
    1   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    2   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    3   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    4   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely','Not applicable (I have not been able to do any of these things in the past 2 weeks)'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक', 'लागू नहीं (मैं पिछले 2 सप्ताहों में इनमें से कोई भी काम करने में सक्षम नहीं रहा/रही हूँ)']],
    5   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    6   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक']],
    7   => ['en'=>['Almost never','Sometimes','Fairly often','Very often','Always'], 'hi'=>['लगभग कभी नहीं', 'कभी-कभार', 'कई बार', 'बहुत बार', 'सदैव']],
    8   => ['en'=>['Almost never','Sometimes','Fairly often','Very often','Always'], 'hi'=>['लगभग कभी नहीं', 'कभी-कभार', 'कई बार', 'बहुत बार', 'सदैव']],
    9   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely','Not applicable (I do not work or study).'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक','लागू नहीं (मैं कार्य या अध्ययन नहीं करता)']],
   10   => ['en'=>['Not at all','Slightly','Moderately','Quite a bit','Extremely','Not applicable (I have not worked or studied in the last 2 weeks).'], 'hi'=>['बिल्कुल नहीं', 'थोड़ा सा', 'मध्यम', 'थोड़ा अधिक', 'अत्यधिक', 'लागू नहीं (पिछ्ले दो सप्ताहों में मैंने कार्य या अध्ययन नहीं किया)']],
 ];

function get_current_lang($lang){
    $langchange = 'en';
    if($lang === 'hi'){
        $langchange = 'hi';
    }
    return $langchange;
}

function render_options($options,$lang) {
    $html = '';
    foreach ($options as $val => $lab) {
        $html .= "<label style='margin-right:1.1rem; display:inline-block; margin-bottom:5px;'><input type='radio' name='opt' value='{$val}' required> " . htmlspecialchars($lab[$lang]) . "</label>";
    }
    return $html;
}

function render_quest3($quest,$options,$lang) {
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext[$lang]) . "</label><div>A: " . render_likert('q3_'.$qnum,$options[$qnum][$lang])  . "</div></div>";
    }
    return $html;
}
function render_quest2($quest,$options) {
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext) . "</label><div>A: " . render_likert('q2_'.$qnum,$options[$qnum])  . "</div></div>";
    }
    return $html;
}

function render_quest($quest,$options,$lang) {
    $html = '';
    foreach ($quest as $qnum => $qtext) {
        $html .= "<div class='qblock'><label class='q'>Q{$qnum}: " . htmlspecialchars($qtext[$lang]) . "</label><div>A: " . render_likert('q'.$qnum,$options[$qnum][$lang])  . "</div></div>";
    }
    return $html;
}

function render_likert($name, $labels) {
    $html = '';
    foreach ($labels as $val => $lab) {
        $html .= "<label style='margin-right:1.1rem; display:inline-block; margin-bottom:5px;'><input type='radio' name='{$name}' value='{$val}' required> " . htmlspecialchars($lab) . "</label>";
    }
    return $html;
}

print_r(render_quest3($quest3,$opt3, 'en'));