<?php
require_once 'db.php';
require_once 'auth.php';

if(!isset($_GET['id'])) {
    header("Location: index1.php");
    exit;
}

$id = $_GET['id'];
$user_reg = $_SESSION['user_reg'];

// Fetch existing data, ensure it belongs to the user
$stmt = $pdo->prepare("SELECT * FROM field_reports WHERE id = ? AND registration_no = ?");
$stmt->execute([$id, $user_reg]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$report) {
    // Not found or not owned
    header("Location: index1.php");
    exit;
}

$fields = [
    'student_name' => 'Student Name', 'department' => 'Department','registration_no' => 'Registration No',
    'student_signature' => 'Student Signature', 'date_of_submission' => 'Date of Submission',
    'field_supervisor_signature' => 'Field Supervisor Signature', 'field_supervisor_name' => 'Field Supervisor Name',
    'field_supervisor_date' => 'Field Supervisor Date', 'college_supervisor_signature' => 'College Supervisor Signature',
    'college_supervisor_name' => 'College Supervisor Name', 'college_supervisor_date' => 'College Supervisor Date',
    'declaration' => 'Declaration', 'acknowledgement' => 'Acknowledgement', 'dedication' => 'Dedication',
    'preface' => 'Preface', 'list_of_abbreviation' => 'List of Abbreviation',
    'introduction_of_organization' => 'Introduction of Organization', 'background_of_organization' => 'Background of Organization',
    'vision_of_organization' => 'Vision of Organization', 'mission_of_organization' => 'Mission of Organization',
    'objective_of_organization' => 'Objective of Organization', 'function_of_organization' => 'Function of Organization',
    'organization_structure' => 'Organization Structure', 'introduction_of_programme' => 'Introduction of Programme',
    'objective_field_work_duration' => 'Objective Field Work Duration', 'management' => 'Management',
    'role_of_the_institute_student_and_organization' => 'Role of Institute, Student and Organization',
    'role_of_workplace_supervisor' => 'Role of Workplace Supervisor', 'role_of_institute_supervisor' => 'Role of Institute Supervisor',
    'introduction_of_field_practice' => 'Introduction of Field Practice', 'activity_assigned_to_the_trainee' => 'Activity Assigned to Trainee',
    'new_things_learnt_at_workplace' => 'New Things Learnt at Workplace (Skills Gained)',
    'personal_contribution_of_student' => 'Personal Contribution of Student',
    'work_related_challenges_before_and_after' => 'Work Related Challenges Before and After',
    'problem_facing_student_in_work_place' => 'Problem Facing Student in Workplace',
    'challenge_notice_gpc' => 'Challenge Notice GPC', 'summary' => 'Summary', 'conclusion' => 'Conclusion',
    'recommendation' => 'Recommendation'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setClause = [];
    $values = [];
    
    foreach ($fields as $field => $label) {
        if ($field !== 'registration_no' && isset($_POST[$field])) {
            $setClause[] = "$field = ?";
            $values[] = $_POST[$field];
        }
    }
    
    $values[] = $id;
    $sql = "UPDATE field_reports SET " . implode(", ", $setClause) . " WHERE id = ? AND registration_no = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(array_merge($values, [$user_reg]))) {
        header("Location: index1.php?msg=updated");
        exit;
    } else {
        $error = "Error updating report";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Field Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-section { background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .form-section h3 { border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Field Report</h1>
        <a href="index1.php" class="btn btn-secondary mb-3">Back to List</a>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-section">
                <h3>Student & Supervisor Information</h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_name" class="form-label">Student Name *</label>
                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo htmlspecialchars($report['student_name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="department" class="form-label">Department *</label>
                       <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <?php
                        $departments = ['ICT', 'HR', 'BUSINESS', 'PHARMACY', 'CO'];
                        foreach ($departments as $dept) {
                            $selected = ($report['department'] == $dept) ? 'selected' : '';
                            echo "<option value=\"$dept\" $selected>$dept</option>";
                        }
                        ?>
                    </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="student_signature" class="form-label">Student Signature</label>
                        <input type="text" class="form-control" id="student_signature" name="student_signature" value="<?php echo htmlspecialchars($report['student_signature']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_of_submission" class="form-label">Date of Submission</label>
                        <input type="date" class="form-control" id="date_of_submission" name="date_of_submission" value="<?php echo $report['date_of_submission']; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="field_supervisor_signature" class="form-label">Field Supervisor Signature</label>
                        <input type="text" class="form-control" id="field_supervisor_signature" name="field_supervisor_signature" value="<?php echo htmlspecialchars($report['field_supervisor_signature']); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="field_supervisor_name" class="form-label">Field Supervisor Name</label>
                        <input type="text" class="form-control" id="field_supervisor_name" name="field_supervisor_name" value="<?php echo htmlspecialchars($report['field_supervisor_name']); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="field_supervisor_date" class="form-label">Field Supervisor Date</label>
                        <input type="date" class="form-control" id="field_supervisor_date" name="field_supervisor_date" value="<?php echo $report['field_supervisor_date']; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="college_supervisor_signature" class="form-label">College Supervisor Signature</label>
                        <input type="text" class="form-control" id="college_supervisor_signature" name="college_supervisor_signature" value="<?php echo htmlspecialchars($report['college_supervisor_signature']); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="college_supervisor_name" class="form-label">College Supervisor Name</label>
                        <input type="text" class="form-control" id="college_supervisor_name" name="college_supervisor_name" value="<?php echo htmlspecialchars($report['college_supervisor_name']); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="college_supervisor_date" class="form-label">College Supervisor Date</label>
                        <input type="date" class="form-control" id="college_supervisor_date" name="college_supervisor_date" value="<?php echo $report['college_supervisor_date']; ?>">
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Preliminary Sections</h3>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="declaration" class="form-label">Declaration</label>
                        <textarea class="form-control" id="declaration" name="declaration" rows="3"><?php echo htmlspecialchars($report['declaration']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="acknowledgement" class="form-label">Acknowledgement</label>
                        <textarea class="form-control" id="acknowledgement" name="acknowledgement" rows="3"><?php echo htmlspecialchars($report['acknowledgement']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="dedication" class="form-label">Dedication</label>
                        <textarea class="form-control" id="dedication" name="dedication" rows="3"><?php echo htmlspecialchars($report['dedication']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="preface" class="form-label">Preface</label>
                        <textarea class="form-control" id="preface" name="preface" rows="3"><?php echo htmlspecialchars($report['preface']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="list_of_abbreviation" class="form-label">List of Abbreviation</label>
                        <textarea class="form-control" id="list_of_abbreviation" name="list_of_abbreviation" rows="3"><?php echo htmlspecialchars($report['list_of_abbreviation']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Include all other sections similar to create.php with values populated from $report -->
            <div class="form-section">
                <h3>Organization Details</h3>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="introduction_of_organization" class="form-label">Introduction of Organization</label>
                        <textarea class="form-control" id="introduction_of_organization" name="introduction_of_organization" rows="3"><?php echo htmlspecialchars($report['introduction_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="background_of_organization" class="form-label">Background of Organization</label>
                        <textarea class="form-control" id="background_of_organization" name="background_of_organization" rows="3"><?php echo htmlspecialchars($report['background_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="vision_of_organization" class="form-label">Vision of Organization</label>
                        <textarea class="form-control" id="vision_of_organization" name="vision_of_organization" rows="3"><?php echo htmlspecialchars($report['vision_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="mission_of_organization" class="form-label">Mission of Organization</label>
                        <textarea class="form-control" id="mission_of_organization" name="mission_of_organization" rows="3"><?php echo htmlspecialchars($report['mission_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="objective_of_organization" class="form-label">Objective of Organization</label>
                        <textarea class="form-control" id="objective_of_organization" name="objective_of_organization" rows="3"><?php echo htmlspecialchars($report['objective_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="function_of_organization" class="form-label">Function of Organization</label>
                        <textarea class="form-control" id="function_of_organization" name="function_of_organization" rows="3"><?php echo htmlspecialchars($report['function_of_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="organization_structure" class="form-label">Organization Structure</label>
                        <textarea class="form-control" id="organization_structure" name="organization_structure" rows="3"><?php echo htmlspecialchars($report['organization_structure']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Continue with remaining sections similarly -->
            <div class="form-section">
                <h3>Programme & Field Work</h3>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="introduction_of_programme" class="form-label">Introduction of Programme</label>
                        <textarea class="form-control" id="introduction_of_programme" name="introduction_of_programme" rows="3"><?php echo htmlspecialchars($report['introduction_of_programme']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="objective_field_work_duration" class="form-label">Objective Field Work Duration</label>
                        <textarea class="form-control" id="objective_field_work_duration" name="objective_field_work_duration" rows="3"><?php echo htmlspecialchars($report['objective_field_work_duration']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="management" class="form-label">Management</label>
                        <textarea class="form-control" id="management" name="management" rows="3"><?php echo htmlspecialchars($report['management']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="role_of_the_institute_student_and_organization" class="form-label">Role of Institute, Student and Organization</label>
                        <textarea class="form-control" id="role_of_the_institute_student_and_organization" name="role_of_the_institute_student_and_organization" rows="3"><?php echo htmlspecialchars($report['role_of_the_institute_student_and_organization']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="role_of_workplace_supervisor" class="form-label">Role of Workplace Supervisor</label>
                        <textarea class="form-control" id="role_of_workplace_supervisor" name="role_of_workplace_supervisor" rows="3"><?php echo htmlspecialchars($report['role_of_workplace_supervisor']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="role_of_institute_supervisor" class="form-label">Role of Institute Supervisor</label>
                        <textarea class="form-control" id="role_of_institute_supervisor" name="role_of_institute_supervisor" rows="3"><?php echo htmlspecialchars($report['role_of_institute_supervisor']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="introduction_of_field_practice" class="form-label">Introduction of Field Practice</label>
                        <textarea class="form-control" id="introduction_of_field_practice" name="introduction_of_field_practice" rows="3"><?php echo htmlspecialchars($report['introduction_of_field_practice']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Training & Experience</h3>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="activity_assigned_to_the_trainee" class="form-label">Activity Assigned to Trainee</label>
                        <textarea class="form-control" id="activity_assigned_to_the_trainee" name="activity_assigned_to_the_trainee" rows="3"><?php echo htmlspecialchars($report['activity_assigned_to_the_trainee']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="new_things_learnt_at_workplace" class="form-label">New Things Learnt at Workplace (Skills Gained)</label>
                        <textarea class="form-control" id="new_things_learnt_at_workplace" name="new_things_learnt_at_workplace" rows="3"><?php echo htmlspecialchars($report['new_things_learnt_at_workplace']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="personal_contribution_of_student" class="form-label">Personal Contribution of Student</label>
                        <textarea class="form-control" id="personal_contribution_of_student" name="personal_contribution_of_student" rows="3"><?php echo htmlspecialchars($report['personal_contribution_of_student']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="work_related_challenges_before_and_after" class="form-label">Work Related Challenges Before and After</label>
                        <textarea class="form-control" id="work_related_challenges_before_and_after" name="work_related_challenges_before_and_after" rows="3"><?php echo htmlspecialchars($report['work_related_challenges_before_and_after']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="problem_facing_student_in_work_place" class="form-label">Problem Facing Student in Workplace</label>
                        <textarea class="form-control" id="problem_facing_student_in_work_place" name="problem_facing_student_in_work_place" rows="3"><?php echo htmlspecialchars($report['problem_facing_student_in_work_place']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="challenge_notice_gpc" class="form-label">Challenge Notice GPC</label>
                        <textarea class="form-control" id="challenge_notice_gpc" name="challenge_notice_gpc" rows="3"><?php echo htmlspecialchars($report['challenge_notice_gpc']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Conclusion & Recommendations</h3>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="summary" class="form-label">Summary</label>
                        <textarea class="form-control" id="summary" name="summary" rows="3"><?php echo htmlspecialchars($report['summary']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="conclusion" class="form-label">Conclusion</label>
                        <textarea class="form-control" id="conclusion" name="conclusion" rows="3"><?php echo htmlspecialchars($report['conclusion']); ?></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="recommendation" class="form-label">Recommendation</label>
                        <textarea class="form-control" id="recommendation" name="recommendation" rows="3"><?php echo htmlspecialchars($report['recommendation']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Report</button>
            <a href="index1.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>