<?php
require_once 'db.php';
require_once 'auth.php';

if(!isset($_GET['id'])) {
    header("Location: index1.php");
    exit;
}

$id = $_GET['id'];
$user_reg = $_SESSION['user_reg'];

$stmt = $pdo->prepare("SELECT * FROM field_reports WHERE id = ? AND registration_no = ?");
$stmt->execute([$id, $user_reg]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$report) {
    header("Location: index1.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Field Report</title>
    <style>
        /* Print-friendly styles */
        body {
            font-family: 'Times New Roman', Arial, serif;
            margin: 20mm;
            color: #000;
            line-height: 1.5;
        }
        .report-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .report-section h3 {
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .field-label {
            font-weight: bold;
        }
        .row {
            margin-bottom: 10px;
        }
        .col-md-6, .col-md-4 {
            display: inline-block;
            width: 48%;
            vertical-align: top;
        }
        .col-md-4 {
            width: 31%;
        }
        hr {
            margin: 20px 0;
        }
        /* Cover page styling */
        .cover-page {
            text-align: center;
            padding: 100px 0;
            page-break-after: always;
        }
        .logo {
            max-width: 150px;
            margin-bottom: 30px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
            }
            .logo {
                max-width: 120px;
            }
        }
        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <div class="print-button no-print">
        <button onclick="window.print();">🖨️ Print / Save as PDF</button>
        <button onclick="window.close();">Close</button>
    </div>

    <!-- Cover Page with Logo -->
    <div class="cover-page">
        <img src="logo.png" alt="GPC Logo" class="logo">
        <h1>FIELD REPORT</h1>
        <h3><?php echo htmlspecialchars($report['department']); ?> DEPARTMENT</h3>
        <hr>
        <p><strong>Student Name:</strong> <?php echo htmlspecialchars($report['student_name']); ?></p>
        <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($report['registration_no']); ?></p>
        <p><strong>Date of Submission:</strong> <?php echo $report['date_of_submission']; ?></p>
        <br><br><br>
        <p>Submitted in partial fulfillment of the requirements for the field work.</p>
    </div>

    <!-- Report Content -->
    <div class="report-section">
        <h3>Student & Supervisor Information</h3>
        <div class="row">
            <div class="col-md-6"><span class="field-label">Student Name:</span> <?php echo htmlspecialchars($report['student_name']); ?></div>
            <div class="col-md-6"><span class="field-label">Registration No:</span> <?php echo htmlspecialchars($report['registration_no']); ?></div>
            <div class="col-md-6"><span class="field-label">Student Signature:</span> <?php echo htmlspecialchars($report['student_signature']); ?></div>
            <div class="col-md-6"><span class="field-label">Date of Submission:</span> <?php echo $report['date_of_submission']; ?></div>
        </div>
        <div class="row">
            <div class="col-md-4"><span class="field-label">Field Supervisor Signature:</span> <?php echo htmlspecialchars($report['field_supervisor_signature']); ?></div>
            <div class="col-md-4"><span class="field-label">Field Supervisor Name:</span> <?php echo htmlspecialchars($report['field_supervisor_name']); ?></div>
            <div class="col-md-4"><span class="field-label">Field Supervisor Date:</span> <?php echo $report['field_supervisor_date']; ?></div>
        </div>
        <div class="row">
            <div class="col-md-4"><span class="field-label">College Supervisor Signature:</span> <?php echo htmlspecialchars($report['college_supervisor_signature']); ?></div>
            <div class="col-md-4"><span class="field-label">College Supervisor Name:</span> <?php echo htmlspecialchars($report['college_supervisor_name']); ?></div>
            <div class="col-md-4"><span class="field-label">College Supervisor Date:</span> <?php echo $report['college_supervisor_date']; ?></div>
        </div>
    </div>

    <div class="report-section">
        <h3>Preliminary Sections</h3>
        <div><span class="field-label">Declaration:</span><br><?php echo nl2br(htmlspecialchars($report['declaration'])); ?></div>
        <div><span class="field-label">Acknowledgement:</span><br><?php echo nl2br(htmlspecialchars($report['acknowledgement'])); ?></div>
        <div><span class="field-label">Dedication:</span><br><?php echo nl2br(htmlspecialchars($report['dedication'])); ?></div>
        <div><span class="field-label">Preface:</span><br><?php echo nl2br(htmlspecialchars($report['preface'])); ?></div>
        <div><span class="field-label">List of Abbreviation:</span><br><?php echo nl2br(htmlspecialchars($report['list_of_abbreviation'])); ?></div>
    </div>

    <div class="report-section">
        <h3>Organization Details</h3>
        <div><span class="field-label">Introduction of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['introduction_of_organization'])); ?></div>
        <div><span class="field-label">Background of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['background_of_organization'])); ?></div>
        <div><span class="field-label">Vision of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['vision_of_organization'])); ?></div>
        <div><span class="field-label">Mission of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['mission_of_organization'])); ?></div>
        <div><span class="field-label">Objective of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['objective_of_organization'])); ?></div>
        <div><span class="field-label">Function of Organization:</span><br><?php echo nl2br(htmlspecialchars($report['function_of_organization'])); ?></div>
        <div><span class="field-label">Organization Structure:</span><br><?php echo nl2br(htmlspecialchars($report['organization_structure'])); ?></div>
    </div>

    <div class="report-section">
        <h3>Programme & Field Work</h3>
        <div><span class="field-label">Introduction of Programme:</span><br><?php echo nl2br(htmlspecialchars($report['introduction_of_programme'])); ?></div>
        <div><span class="field-label">Objective Field Work Duration:</span><br><?php echo nl2br(htmlspecialchars($report['objective_field_work_duration'])); ?></div>
        <div><span class="field-label">Management:</span><br><?php echo nl2br(htmlspecialchars($report['management'])); ?></div>
        <div><span class="field-label">Role of Institute, Student and Organization:</span><br><?php echo nl2br(htmlspecialchars($report['role_of_the_institute_student_and_organization'])); ?></div>
        <div><span class="field-label">Role of Workplace Supervisor:</span><br><?php echo nl2br(htmlspecialchars($report['role_of_workplace_supervisor'])); ?></div>
        <div><span class="field-label">Role of Institute Supervisor:</span><br><?php echo nl2br(htmlspecialchars($report['role_of_institute_supervisor'])); ?></div>
        <div><span class="field-label">Introduction of Field Practice:</span><br><?php echo nl2br(htmlspecialchars($report['introduction_of_field_practice'])); ?></div>
    </div>

    <div class="report-section">
        <h3>Training & Experience</h3>
        <div><span class="field-label">Activity Assigned to Trainee:</span><br><?php echo nl2br(htmlspecialchars($report['activity_assigned_to_the_trainee'])); ?></div>
        <div><span class="field-label">New Things Learnt at Workplace:</span><br><?php echo nl2br(htmlspecialchars($report['new_things_learnt_at_workplace'])); ?></div>
        <div><span class="field-label">Personal Contribution of Student:</span><br><?php echo nl2br(htmlspecialchars($report['personal_contribution_of_student'])); ?></div>
        <div><span class="field-label">Work Related Challenges Before and After:</span><br><?php echo nl2br(htmlspecialchars($report['work_related_challenges_before_and_after'])); ?></div>
        <div><span class="field-label">Problem Facing Student in Workplace:</span><br><?php echo nl2br(htmlspecialchars($report['problem_facing_student_in_work_place'])); ?></div>
        <div><span class="field-label">Challenge Notice GPC:</span><br><?php echo nl2br(htmlspecialchars($report['challenge_notice_gpc'])); ?></div>
    </div>

    <div class="report-section">
        <h3>Conclusion & Recommendations</h3>
        <div><span class="field-label">Summary:</span><br><?php echo nl2br(htmlspecialchars($report['summary'])); ?></div>
        <div><span class="field-label">Conclusion:</span><br><?php echo nl2br(htmlspecialchars($report['conclusion'])); ?></div>
        <div><span class="field-label">Recommendation:</span><br><?php echo nl2br(htmlspecialchars($report['recommendation'])); ?></div>
    </div>

    <div class="no-print" style="text-align:center; margin-top: 30px;">
        <hr>
        <p>To download as PDF: Click <strong>Print / Save as PDF</strong> → Choose <strong>Save as PDF</strong> as destination.</p>
    </div>
</body>
</html>