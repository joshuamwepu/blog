<?php
session_start();
// apply.php
$pageTitle = "Programs Offered";
include('includes/header.php');

$success = $error = "";

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Database connection (MySQL with PDO)
$host = 'localhost';
$dbname = 'school.com';
$username = 'root';
$password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        function validateAndUploadFile($file, $prefix) {
            $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
            $maxSize = 2 * 1024 * 1024;

            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("File upload error.");
            }

            $fileMime = mime_content_type($file['tmp_name']);
            $fileSize = $file['size'];

            if (!in_array($fileMime, $allowedTypes)) {
                throw new Exception("Invalid file type.");
            }

            if ($fileSize > $maxSize) {
                throw new Exception("File too large. Max 2MB.");
            }

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $safeName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $uploadPath = $uploadDir . $safeName;
            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                throw new Exception("Failed to save uploaded file.");
            }

            return $uploadPath;
        }

        $name         = htmlspecialchars(trim($_POST['name']));
        $last_name    = htmlspecialchars(trim($_POST['last_name']));
        $email        = htmlspecialchars(trim($_POST['email']));
        $gender       = $_POST['gender'];
        $intake       = $_POST['intake'];
        $dob          = $_POST['date_of_birth'];
        $mobile       = htmlspecialchars(trim($_POST['mobile_number']));
        $address      = htmlspecialchars(trim($_POST['address']));
        $religion     = $_POST['religion'];
        $program      = $_POST['program'];
        $mode         = $_POST['mode_of_study'];

        $nrc_path = validateAndUploadFile($_FILES['nrc'], 'nrc');
        $results_path = validateAndUploadFile($_FILES['results'], 'results');

        $stmt = $pdo->prepare("INSERT INTO admissions 
            (name, last_name, email, gender, intake, date_of_birth, mobile_number, address, religion, program, mode_of_study, nrc_file, results_file) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $name, $last_name, $email, $gender, $intake, $dob, $mobile, $address,
            $religion, $program, $mode, $nrc_path, $results_path
        ]);

        $_SESSION['success'] = "Application submitted successfully!";
        header("Location: apply.php");
        exit();

    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!-- About Us Hero Banner -->
<section class="about-banner text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)), url('assets/images/w16.jpg') center/cover no-repeat;">
  <div class="container">
    <h1 class="display-4 fw-bold ">Application Form</h1>
    <p class="lead">Empowering students through knowledge, innovation, and integrity.</p>
  </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
<div class="card shadow">
<div class="card-body p-4">
     <h3 class="text-primary text-center mb-4">Application Fee K150</h3>
<h4 class="text-center mb-4">Student Application Form</h4>

<?php if ($success): ?>
<div class="alert alert-success text-center"><?= $success ?></div>
<?php elseif ($error): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<div class="mb-3">
<label class="form-label">First Name *</label>
<input type="text" class="form-control" name="name" required>
</div>
<div class="mb-3">
<label class="form-label">Last Name *</label>
<input type="text" class="form-control" name="last_name" required>
</div>
<div class="mb-3">
<label class="form-label">Email *</label>
<input type="email" class="form-control" name="email" required>
</div>

<div class="mb-3">
<label class="form-label">Gender *</label>
<select class="form-select" name="gender" required>
<option value="">--Select Gender--</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Nonbinary">Nonbinary</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Intake *</label>
<select class="form-select" name="intake" required>
<option value="">--Select Intake--</option>
<option value="January">January Intake</option>
<option value="May">May Intake</option>
<option value="September">September Intake</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Date of Birth *</label>
<input type="date" class="form-control" name="date_of_birth" required>
</div>
<div class="mb-3">
<label class="form-label">Mobile Number *</label>
<input type="text" class="form-control" name="mobile_number" required>
</div>
<div class="mb-3">
<label class="form-label">Address *</label>
<textarea class="form-control" name="address" rows="2" required></textarea>
</div>
<div class="mb-3">
<label class="form-label">Religion *</label>
<select class="form-select" name="religion" required>
<option value="">--Select Religion--</option>
<option value="Christianity">Christianity</option>
<option value="Islam">Islam</option>
<option value="Buddhism">Buddhism</option>
<option value="Other">Other</option>
</select>
</div>
<div class="mb-3">
    <label class="form-label">Program *</label>
    <select class="form-select" name="program" required>
        <option value="">--Select Program--</option>
        <option value="Bachelor in Accountancy">Bachelor in Accountancy</option>
        <option value="Bachelor in Banking and Finance">Bachelor in Banking and Finance</option>
        <option value="Bachelor in Business Administration">Bachelor in Business Administration</option>
        <option value="Bachelor in Human Resource">Bachelor in Human Resource</option>
        <option value="Bachelor in ICT with Education">Bachelor in ICT with Education</option>
        <option value="Bachelor in Leadership">Bachelor in Leadership</option>
        <option value="Bachelor in Marketing">Bachelor in Marketing</option>
        <option value="Bachelor in Monitoring and Evaluation">Bachelor in Monitoring and Evaluation</option>
        <option value="Bachelor in Primary Education">Bachelor in Primary Education</option>
        <option value="Bachelor in Public Administration">Bachelor in Public Administration</option>
        <option value="Bachelor in Secondary Education">Bachelor in Secondary Education</option>
        <option value="Bachelor in Security Management">Bachelor in Security Management</option>
        <option value="Bachelor in Social Work">Bachelor in Social Work</option>
        <option value="Bachelor in Teaching Methodology">Bachelor in Teaching Methodology</option>
        <option value="Bachelor in Theology">Bachelor in Theology</option>
        <option value="Certificate in Clinical Counselling">Certificate in Clinical Counselling</option>
        <option value="Certificate in Fashion Designing and Texture Technology">Certificate in Fashion Designing and Texture Technology</option>
        <option value="Certificate in Health Care Nursing Assistant">Certificate in Health Care Nursing Assistant</option>
        <option value="Certificate in HIV/AIDS Management">Certificate in HIV/AIDS Management</option>
        <option value="Certificate in Power Electrical">Certificate in Power Electrical</option>
        <option value="Certificate in Public Health Counselling">Certificate in Public Health Counselling</option>
        <option value="Certificate in Security Management">Certificate in Security Management</option>
        <option value="Certificate in Social Work">Certificate in Social Work</option>
        <option value="Certificate in Theology">Certificate in Theology</option>
        <option value="Diploma in Accountancy">Diploma in Accountancy</option>
        <option value="Diploma in Banking and Finance">Diploma in Banking and Finance</option>
        <option value="Diploma in Business Administration">Diploma in Business Administration</option>
        <option value="Diploma in Human Resource">Diploma in Human Resource</option>
        <option value="Diploma in ICT with Education">Diploma in ICT with Education</option>
        <option value="Diploma in Information Communication Technology">Diploma in Information Communication Technology</option>
        <option value="Diploma in Leadership">Diploma in Leadership</option>
        <option value="Diploma in Marketing">Diploma in Marketing</option>
        <option value="Diploma in Monitoring and Evaluation">Diploma in Monitoring and Evaluation</option>
        <option value="Diploma in Primary Education">Diploma in Primary Education</option>
        <option value="Diploma in Procurement Mgt / Purchasing and Supply">Diploma in Procurement Mgt / Purchasing and Supply</option>
        <option value="Diploma in Public Administration">Diploma in Public Administration</option>
        <option value="Diploma in Secondary Education">Diploma in Secondary Education</option>
        <option value="Diploma in Security Management">Diploma in Security Management</option>
        <option value="Diploma in Social Work">Diploma in Social Work</option>
        <option value="Diploma in Strategic Management">Diploma in Strategic Management</option>
        <option value="Diploma in Teaching Methodology">Diploma in Teaching Methodology</option>
        <option value="Diploma in Theology">Diploma in Theology</option>
    </select>
</div>
<div class="mb-3">
<label class="form-label">Mode of Study *</label>
<select class="form-select" name="mode_of_study" required>
<option value="">--Select Mode--</option>
<option value="Distance">Distance</option>
<option value="Full Time">Full Time</option>
<option value="Online">Online</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Upload NRC (PDF or Image) *</label>
<input type="file" class="form-control" name="nrc" accept=".pdf,.jpg,.jpeg,.png" required>
</div>
<div class="mb-4">
<label class="form-label">Upload Results Document *</label>
<input type="file" class="form-control" name="results" accept=".pdf,.jpg,.jpeg,.png" required>
</div>
<div class="d-grid">
<button type="submit" class="btn btn-primary">Submit Application</button>
</div>
</form>
</div>
</div>
        </div>
    </div>
</div>
<style>
    <style>
@media (max-width: 576px) {
    select.form-select {
        font-size: 14px;
        padding: 8px;
        white-space: normal; /* allow option text to wrap */
        overflow-x: auto;
    }

    .form-select option {
        white-space: normal; /* let long option text wrap to next line */
    }
}
</style>
</style>
<?php include('includes/footer.php'); ?>
