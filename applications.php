<?php
session_start();
$pageTitle = "Submitted Applications";
include('includes/header.php');

// Database connection
$host = 'localhost';
$dbname = 'school.com';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM admissions ORDER BY id DESC");
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!-- Hero Section -->
<section class="text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url('assets/images/w16.jpg') center/cover no-repeat;">
    <div class="container">
        <h1 class="display-4 fw-bold">All Applications</h1>
        <p class="lead">Below is the list of submitted student applications</p>
    </div>
</section>

<!-- Applications Table -->
<div class="container py-5">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Intake</th>
                    <th>Program</th>
                    <th>Study Mode</th>
                    <th>DOB</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Religion</th>
                    <th>NRC</th>
                    <th>Results</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($applications): ?>
                    <?php foreach ($applications as $i => $app): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($app['name'] . ' ' . $app['last_name']) ?></td>
                            <td><?= htmlspecialchars($app['email']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($app['gender']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($app['intake']) ?></td>
                            <td><?= htmlspecialchars($app['program']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($app['mode_of_study']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($app['date_of_birth']) ?></td>
                            <td><?= htmlspecialchars($app['mobile_number']) ?></td>
                            <td><?= htmlspecialchars($app['address']) ?></td>
                            <td><?= htmlspecialchars($app['religion']) ?></td>
                            <td class="text-center">
                                <a href="<?= htmlspecialchars($app['nrc_file']) ?>" target="_blank" class="btn btn-sm btn-primary">View NRC</a>
                            </td>
                            <td class="text-center">
                                <a href="<?= htmlspecialchars($app['results_file']) ?>" target="_blank" class="btn btn-sm btn-success">View Results</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="13" class="text-center">No applications found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('includes/footer.php'); ?>
