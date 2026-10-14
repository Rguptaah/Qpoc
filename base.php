<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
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

function api_load_dashboard($pdo){
    $rows = $pdo->query("
        SELECT 
    q1.patient_ref_id,
    q1.respondent_name,
    q1.created_at,
    q1.user_id,
    q1.total_pct AS q1_pct,
    q2.id AS q2_done,
    q3.id AS q3_done
FROM responses_q1 q1
LEFT JOIN responses_q2 q2 ON q1.patient_ref_id = q2.patient_ref_id
LEFT JOIN responses_q3 q3 ON q1.patient_ref_id = q3.patient_ref_id
WHERE (:uid IS NULL OR q1.user_id = :uid)
ORDER BY q1.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

    ob_start();
    ?>
    <h2>Patients</h2>
    <table border="1" width="100%">
    <tr><th>Name</th><th>Status</th><th>Action</th></tr>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['respondent_name']) ?></td>
      <td><?= ($r['q2_done'] && $r['q3_done']) ? 'Completed' : 'Pending' ?></td>
      <td>
        <?php if(!$r['q2_done'] || !$r['q3_done']): ?>
          <button onclick="continuePatient('<?= $r['patient_ref_id'] ?>')">Continue</button>
        <?php else: ?>
          <button onclick="viewFinalReport('<?= $r['patient_ref_id'] ?>')">View</button>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    </table>
    <?php
    echo json_encode(['html'=>ob_get_clean()]);
}

function api_resume_patient($pdo,$input){
    $ref = $input['ref'];

    // Fetch base patient info from Q1 (mandatory)
    $stmt = $pdo->prepare("SELECT * FROM responses_q1 WHERE patient_ref_id=?");
    $stmt->execute([$ref]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$patient) {
        echo json_encode(['error'=>'Invalid patient']);
        return;
    }

    // Determine progress
    $q2 = $pdo->prepare("SELECT id FROM responses_q2 WHERE patient_ref_id=?");
    $q3 = $pdo->prepare("SELECT id FROM responses_q3 WHERE patient_ref_id=?");

    $q2->execute([$ref]);
    $q3->execute([$ref]);

    if (!$q2->fetch()) {
        $next = 'q2';
    } elseif (!$q3->fetch()) {
        $next = 'q3';
    } else {
        echo json_encode(['completed'=>true]);
        return;
    }

    // Render questionnaire
    api_render_questionnaire($pdo, $patient, $next);
}

function api_render_questionnaire($pdo, $patient, $qtype){

    ob_start();
    ?>

    <h2>
        <?= $qtype === 'q2' ? 'Questionnaire 2 – CNAQ' : 'Questionnaire 3 – Dyspepsia Index' ?>
    </h2>

    <form id="spaForm">

        <input type="hidden" name="patient_ref_id" value="<?= htmlspecialchars($patient['patient_ref_id']) ?>">
        <input type="hidden" name="name" value="<?= htmlspecialchars($patient['respondent_name']) ?>">
        <input type="hidden" name="age" value="<?= htmlspecialchars($patient['respondent_age']) ?>">
        <input type="hidden" name="gender" value="<?= htmlspecialchars($patient['respondent_gender']) ?>">

        <?php
        if ($qtype === 'q2') {
            // ✅ USE YOUR EXISTING FUNCTION
            echo render_quest2($GLOBALS['quest2'], $GLOBALS['opt2']);
        }

        if ($qtype === 'q3') {
            // ✅ OPTION BASED Q3
            echo render_quest3(
                $GLOBALS['quest3'],
                $GLOBALS['opt3'],
                'en'
            );
        }
        ?>

        <br>
        <button type="button" onclick="submitQuestionnaire('<?= $qtype ?>')">
            Submit
        </button>
        <button type="button" onclick="backToDashboard()">Cancel</button>
    </form>

    <?php
    echo json_encode(['html'=>ob_get_clean()]);
}

function api_submit_q2($pdo,$data){

    $answers = [];
    for ($i=1;$i<=8;$i++){
        $k = "q2_$i";
        if (!isset($data[$k])) {
            echo json_encode(['error'=>"Missing Q2-$i"]);
            return;
        }
        $answers[$k] = (int)$data[$k];
    }

    $total_raw = array_sum($answers);
    $total_pct = round(($total_raw / 40) * 100,2);

    $stmt = $pdo->prepare("
        INSERT INTO responses_q2
        (respondent_name, respondent_age, respondent_gender,
         patient_ref_id, user_id, answers, total_raw, total_pct)
        VALUES (?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $data['name'],
        $data['age'],
        $data['gender'],
        $data['patient_ref_id'],
        $_SESSION['user_id'],
        json_encode($answers),
        $total_raw,
        $total_pct
    ]);

    echo json_encode(['success'=>true]);
}

function api_submit_q3($pdo,$data){

    $answers = [];
    $total_raw = 0;

    for ($i=1;$i<=10;$i++){
        $k = "q3_$i";
        if (!isset($data[$k])) {
            echo json_encode(['error'=>"Missing Q3-$i"]);
            return;
        }
        $val = (int)$data[$k];
        $answers[$k] = $val;
        $total_raw += ($val + 1);
    }

    $total_pct = round(($total_raw / 100) * 100,2);

    $stmt = $pdo->prepare("
        INSERT INTO responses_q3
        (respondent_name, respondent_age, respondent_gender,
         patient_ref_id, user_id, option_answers,
         option_raw, total_raw, total_pct)
        VALUES (?,?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $data['name'],
        $data['age'],
        $data['gender'],
        $data['patient_ref_id'],
        $_SESSION['user_id'],
        json_encode($answers),
        $total_raw,
        $total_raw,
        $total_pct
    ]);

    echo json_encode(['success'=>true]);
}





// ===== SPA API HANDLER =====
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_SERVER['CONTENT_TYPE'])
    && str_contains($_SERVER['CONTENT_TYPE'], 'application/json')) {

    $input = json_decode(file_get_contents("php://input"), true);
    $action = $input['action'] ?? '';

    $pdo = connect_pdo($dbHost,$dbName,$dbUser,$dbPass);

    switch ($action) {

        case 'load_dashboard':
            api_load_dashboard($pdo);
            break;

        case 'resume_patient':
            api_resume_patient($pdo, $input);
            break;

        case 'submit_q1':
            api_submit_q1($pdo, $input);
            break;

        case 'submit_q2':
            api_submit_q2($pdo, $input);
            break;

        case 'submit_q3':
            api_submit_q3($pdo, $input);
            break;

        case 'final_report':
            api_final_report($pdo, $input);
            break;

        default:
            echo json_encode(['error'=>'Invalid SPA action']);
    }
    exit;
}

?>
<!-- HTML Render Once -->


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Patient Assessment SPA</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{font-family:Arial;background:#eef4f6;margin:0}
.hidden{display:none}
.container{max-width:1200px;margin:auto;padding:20px}
</style>
</head>
<body>

<div class="container">

  <div id="dashboard"></div>

  <div id="questionnaire" class="hidden"></div>

  <div id="report" class="hidden"></div>

</div>

<script>
async function api(action, data = {}) {
    data.action = action;
    const res = await fetch("base.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify(data)
    });
    return res.json();
}
</script>

<script src="spa.js"></script>
</body>
</html>



<!-- Javascript Router -->


<!-- PHP API Router (AJAX only) -->