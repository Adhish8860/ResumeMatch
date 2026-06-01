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

?>

<!DOCTYPE html>
<html>
<head>

    <title>View Resume</title>

    <link rel="stylesheet" href="css/resume.css">

</head>

<body>

<div style="text-align:center; margin:20px;">

    <button onclick="downloadPDF()">
        Download PDF
    </button>

</div>

<div id="resume" class="preview-section">

    <div class="resume-header">

        <h1><?php echo $resume['fullname']; ?></h1>

        <div class="linkedin">
            <?php echo $resume['linkedin']; ?>
        </div>

        <div class="contact-info">

            <?php echo $resume['location']; ?>

            | <?php echo $resume['phone']; ?>

            | <?php echo $resume['email']; ?>

            <?php
            if($resume['github'] != "")
            {
                echo " | " . $resume['github'];
            }
            ?>

        </div>

    </div>

    <hr>

    <h2>CAREER OBJECTIVE</h2>

    <pre class="resume-text"><?php echo $resume['objective']; ?></pre>

    <hr>

    <h2>EDUCATION</h2>

    <pre class="resume-text"><?php echo $resume['education']; ?></pre>

    <hr>

    <h2>PROJECTS</h2>

    <pre class="resume-text"><?php echo $resume['projects']; ?></pre>

    <hr>

    <h2>SKILLS</h2>

    <pre class="resume-text"><?php echo $resume['skills']; ?></pre>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

function downloadPDF()
{
    var element = document.getElementById("resume");

    var opt = {
        margin: [10,10,10,10],
        filename: "<?php echo str_replace(' ','_',$resume['fullname']); ?>_Resume.pdf",
        image: { type: 'jpeg', quality: 1 },
        html2canvas: {
            scale: 3,
            useCORS: true
        },
        jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait'
        },
        pagebreak: {
            mode: ['avoid-all']
        }
    };

    html2pdf().set(opt).from(element).save();
}

</script>

</body>
</html>