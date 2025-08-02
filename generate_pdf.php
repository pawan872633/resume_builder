<?php
require_once __DIR__ . '/vendor/autoload.php'; // ✅ Yeh line ab sahi hai
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

function safe($key) {
    return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : '';
}

$name = safe('fullname');
$phone = safe('phone');
$linkedin = safe('linkedin');
$github = safe('github');
$website = safe('website');
$summary = safe('summary');
$degree = safe('degree');
$university = safe('university');
$edu_duration = safe('edu_duration');
$cgpa = safe('cgpa');
$skills = safe('skills');
$projects = safe('projects');
$certifications = safe('certifications');
$achievements = safe('achievements');
$languages = safe('languages');
$dob = safe('dob');
$address = safe('address');

$html = "
<html>
<head>
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11pt;
        margin: 0;
        padding: 0;
    }
    .container {
        border: 1px solid #000;
        padding: 20px;
        height: 100%;
        box-sizing: border-box;
    }
    h2 {
        color: #007acc;
        margin-bottom: 4px;
        text-align: center;
        text-transform: capitalize;
    }
    .contact {
        text-align: center;
        margin-bottom: 10px;
        line-height: 1.6;
    }
    .contact p {
        margin: 4px 0;
    }
    .contact span {
        display: inline-block;
        margin-right: 6px;
        font-weight: bold;
    }
    .section {
        margin-top: 12px;
    }
    .section-title {
        font-weight: bold;
        color: #333;
        font-size: 12pt;
        margin-bottom: 4px;
    }
    p, a {
        margin: 2px 0;
        color: #000;
        text-decoration: none;
    }
    hr {
        border: none;
        height: 1px;
        background-color: #999;
        margin: 10px 0;
    }
</style>
</head>
<body>
<div class='container'>

<h2>$name</h2>
<hr>

<div class='contact'>
" . (!empty($phone) ? "<p><span>📞</span>$phone</p>" : "") .
(!empty($linkedin) ? "<p><span>🔗</span><a href='$linkedin'>$linkedin</a></p>" : "") .
(!empty($github) ? "<p><span>🐙</span><a href='$github'>$github</a></p>" : "") .
(!empty($website) ? "<p><span>🌐</span><a href='$website'>$website</a></p>" : "") .
"
</div>

<hr>

<div class='section'>
<div class='section-title'>📄 Professional Summary</div>
<p>$summary</p>
</div>

<hr>

<div class='section'>
<div class='section-title'>🎓 Education</div>
<p><b>$degree</b><br>$university ($edu_duration)<br>CGPA: $cgpa</p>
</div>

<hr>

<div class='section'>
<div class='section-title'>💻 Technical Skills</div>
<p>$skills</p>
</div>
<hr>";

if (!empty($projects)) {
$html .= "<div class='section'>
<div class='section-title'>🛠 Projects</div>
<p>$projects</p>
</div>
<hr>";
}

if (!empty($certifications)) {
$html .= "<div class='section'>
<div class='section-title'>📜 Certifications</div>
<p>$certifications</p>
</div>
<hr>";
}

if (!empty($achievements)) {
$html .= "<div class='section'>
<div class='section-title'>🏆 Achievements</div>
<p>$achievements</p>
</div>
<hr>";
}

if (!empty($languages)) {
$html .= "<div class='section'>
<div class='section-title'>🗣 Languages</div>
<p>$languages</p>
</div>
<hr>";
}

$html .= "<div class='section'>
<div class='section-title'>🧍 Personal Details</div>
<p><span>🎂</span> $dob<br><span>📍</span> $address</p>
</div>

</div> <!-- container -->
</body>
</html>";

$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'dejavusans',
    'margin_top' => 0,
    'margin_bottom' => 0,
    'margin_left' => 0,
    'margin_right' => 0,
    'format' => 'A4'
]);

$mpdf->WriteHTML($html);
$mpdf->Output('resume.pdf', 'I');
?>
