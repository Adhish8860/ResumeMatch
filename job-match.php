<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM resumes WHERE id='$id'";
$result = mysqli_query($conn,$sql);

$resume = mysqli_fetch_assoc($result);

$matchScore = "";
$atsScore = "";
$matchedSkills = [];
$missingSkills = [];

if(isset($_POST['analyze']))
{
    $jobDescription = strtolower($_POST['job_description']);

    $resumeSkills = explode(",", strtolower($resume['skills']));

    $totalSkills = count($resumeSkills);
    $matchedCount = 0;

    foreach($resumeSkills as $skill)
    {
        $skill = trim($skill);

        if(strpos($jobDescription, $skill) !== false)
        {
            $matchedSkills[] = $skill;
            $matchedCount++;
        }
        else
        {
            $missingSkills[] = $skill;
        }
    }

    if($totalSkills > 0)
    {
        $matchScore = round(($matchedCount / $totalSkills) * 100);
    }

    $atsScore = $matchScore;

    if(!empty($resume['email']))
        $atsScore += 5;

    if(!empty($resume['phone']))
        $atsScore += 5;

    if(!empty($resume['education']))
        $atsScore += 5;

    if(!empty($resume['projects']))
        $atsScore += 5;

    if($atsScore > 100)
        $atsScore = 100;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Job Match Analyzer</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    padding:30px;
}

.container{
    max-width:1000px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

textarea{
    width:100%;
    height:250px;
    padding:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    margin-top:15px;
    padding:12px 25px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

.result{
    margin-top:30px;
}

.score{
    font-size:30px;
    font-weight:bold;
    color:#2563eb;
}

.ats{
    font-size:26px;
    color:#16a34a;
    margin-top:10px;
}

.progress{
    width:100%;
    height:25px;
    background:#ddd;
    border-radius:20px;
    overflow:hidden;
    margin:15px 0;
}

.progress-bar{
    height:100%;
    background:#2563eb;
}

.card{
    background:#f8fafc;
    padding:15px;
    margin-top:15px;
    border-radius:8px;
}

ul{
    margin-top:10px;
}

li{
    margin-bottom:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>Job Match Analyzer</h2>

<h3><?php echo $resume['fullname']; ?></h3>

<p>
<strong>Resume Skills:</strong><br>
<?php echo $resume['skills']; ?>
</p>

<form method="POST">

<textarea
name="job_description"
placeholder="Paste Job Description Here..."
required></textarea>

<button type="submit" name="analyze">
Analyze Resume
</button>

</form>

<?php
if($matchScore !== "")
{
?>

<div class="result">

<h2>Analysis Result</h2>

<div class="score">
Match Score: <?php echo $matchScore; ?>%
</div>

<div class="progress">
    <div class="progress-bar"
         style="width:<?php echo $matchScore; ?>%">
    </div>
</div>

<div class="ats">
ATS Score: <?php echo $atsScore; ?>/100
</div>

<div class="card">

<h3>Matched Skills</h3>

<ul>

<?php

foreach($matchedSkills as $skill)
{
    echo "<li>✔ " . ucfirst($skill) . "</li>";
}

?>

</ul>

</div>

<div class="card">

<h3>Missing Skills</h3>

<ul>

<?php

foreach($missingSkills as $skill)
{
    echo "<li>✘ " . ucfirst($skill) . "</li>";
}

?>

</ul>

</div>

<div class="card">

<h3>Suggestions</h3>

<ul>

<?php

if(empty($resume['linkedin']))
{
    echo "<li>Add LinkedIn Profile</li>";
}

if(empty($resume['github']))
{
    echo "<li>Add GitHub Profile</li>";
}

if(strlen($resume['objective']) < 50)
{
    echo "<li>Expand Career Objective</li>";
}

if(count($missingSkills) > 0)
{
    echo "<li>Add skills required for this job</li>";
}

if($matchScore < 60)
{
    echo "<li>Resume needs more relevant keywords</li>";
}

?>

</ul>

</div>

</div>

<?php
}
?>

</div>

</body>
</html>