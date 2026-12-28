
<?php
require_once __DIR__ . "/db_connect.php";

// Get BUP information from the database
$sql = "SELECT * FROM Public_Uni WHERE PublicUniID = 6";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("BUP information not found.");
}

$university = $result->fetch_assoc();

// Escape output
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, 'UTF-8');
}

// Format dates
function formatDate($date) {
    if (empty($date)) {
        return "Not announced";
    }

    $timestamp = strtotime($date);
    return $timestamp ? date("d F Y", $timestamp) : "Not announced";
}

// Extract GPA requirements from database text
function extractGPA($text, $group) {
    $pattern = '/([0-9]+(?:\.[0-9]+)?)\s*\(' . preg_quote($group, '/') . '\)/i';

    if (preg_match($pattern, (string)$text, $matches)) {
        return (float)$matches[1];
    }

    return 0;
}

$scienceSSC = extractGPA($university['Required SSC GPA'], 'Science');
$otherSSC = extractGPA($university['Required SSC GPA'], 'Others');

$scienceHSC = extractGPA($university['Required HSC GPA'], 'Science');
$otherHSC = extractGPA($university['Required HSC GPA'], 'Others');

// Split admission units
$units = array_filter(
    array_map('trim', explode(',', $university['Exam Units']))
);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admission Orbit - BUP</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="hero">

    <a href="publicDashboard.html" class="back-link">
        ← Back to Universities
    </a>

    <p class="university-type">Public University</p>

    <h1><?php echo e($university['University Name']); ?></h1>

    <p>
        BUP - <?php echo e($university['District']); ?>, Bangladesh
    </p>

</header>

<main class="container">

    <!-- Statistics -->
    <section class="stats-grid">

        <div class="stat-card">
            <h3>Application Start</h3>
            <p>
                <?php echo formatDate($university['Application Starting Date']); ?>
            </p>
        </div>

        <div class="stat-card">
            <h3>Application Deadline</h3>
            <p>
                <?php echo formatDate($university['Application Ending Date']); ?>
            </p>
        </div>

        <div class="stat-card">
            <h3>Total Seats</h3>
            <p>
                <?php echo e($university['Available Seats']); ?>
            </p>
        </div>

        <div class="stat-card">
            <h3>Exam Format</h3>
            <p>
                <?php echo e($university['Exam Format']); ?>
                - <?php echo e($university['Exam Marks']); ?> Marks
            </p>
        </div>

    </section>

    <!-- Main Content -->
    <section class="content-grid">

        <div class="details-card">

            <h2>Admission Details</h2>

            <!-- GPA Requirements -->
            <div class="section-item">

                <h3>Required GPA</h3>

                <p>
                    <strong>Science Group:</strong>
                    SSC <?php echo e($scienceSSC); ?>,
                    HSC <?php echo e($scienceHSC); ?>
                </p>

                <p>
                    <strong>Other Groups:</strong>
                    SSC <?php echo e($otherSSC); ?>,
                    HSC <?php echo e($otherHSC); ?>
                </p>

            </div>

            <!-- Application Fee -->
            <div class="section-item">

                <h3>Application Fee</h3>

                <p>
                    <?php echo e($university['Application Fees']); ?>
                </p>

            </div>

            <!-- Admission Units -->
            <div class="section-item">

                <h3>Admission Units</h3>

                <?php foreach ($units as $unit): ?>

                    <p>
                        Unit <?php echo e($unit); ?>
                    </p>

                <?php endforeach; ?>

            </div>

            <!-- Exam Information -->
            <div class="section-item">

                <h3>Exam Information</h3>

                <p>
                    Exam Format:
                    <?php echo e($university['Exam Format']); ?>
                </p>

                <p>
                    Total Marks:
                    <?php echo e($university['Exam Marks']); ?>
                </p>

            </div>

            <!-- Exam Subjects -->
            <div class="section-item">

                <h3>Exam Subjects</h3>

                <p>
                    <?php echo e($university['Exam Subjects']); ?>
                </p>

            </div>

            <!-- Departments -->
            <div class="section-item">

                <h3>Departments</h3>

                <p>
                    <?php echo nl2br(e($university['Department Wise Seats'])); ?>
                </p>

            </div>

            <!-- Additional Information -->
            <?php if (!empty(trim($university['Additional Information'] ?? ''))): ?>

                <div class="section-item">

                    <h3>Additional Information</h3>

                    <p>
                        <?php echo nl2br(e($university['Additional Information'])); ?>
                    </p>

                </div>

            <?php endif; ?>

            <!-- University Location -->
            <div class="section-item">

                <h3>University Location</h3>

                <p>
                    <?php echo e($university['District']); ?>, Bangladesh
                </p>

            </div>

        </div>

        <!-- Eligibility Checker -->
        <div class="eligibility">

            <h2>Eligibility Checker</h2>

            <p>
                Enter your academic information to check your eligibility.
            </p>

            <div class="input-group">

                <label for="unit">Select Unit</label>

                <select id="unit">

                    <option value="">Select Unit</option>

                    <?php foreach ($units as $unit): ?>

                        <option value="<?php echo e($unit); ?>">
                            <?php echo e($unit); ?> Unit
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="input-group">

                <label for="ssc">SSC GPA</label>

                <input
                    type="number"
                    id="ssc"
                    min="0"
                    max="5"
                    step="0.01"
                    placeholder="Enter SSC GPA"
                >

            </div>

            <div class="input-group">

                <label for="hsc">HSC GPA</label>

                <input
                    type="number"
                    id="hsc"
                    min="0"
                    max="5"
                    step="0.01"
                    placeholder="Enter HSC GPA"
                >

            </div>

            <div class="input-group">

                <label for="group">Academic Group</label>

                <select id="group">

                    <option value="">Select Group</option>
                    <option value="Science">Science</option>
                    <option value="Humanities">Humanities</option>
                    <option value="Commerce">Commerce</option>

                </select>

            </div>

            <!-- Database GPA values passed to JavaScript -->
            <div
                id="eligibility"
                data-science-ssc="<?php echo e($scienceSSC); ?>"
                data-science-hsc="<?php echo e($scienceHSC); ?>"
                data-other-ssc="<?php echo e($otherSSC); ?>"
                data-other-hsc="<?php echo e($otherHSC); ?>"
            ></div>

            <div id="result"></div>

            <div class="buttons">

                <button
                    type="button"
                    class="apply"
                    id="applyBtn"
                    disabled
                >
                    Apply
                </button>

                <a href="publicDashboard.html" class="back">
                    Back
                </a>

            </div>

        </div>

    </section>

</main>

<script src="bup.js"></script>

</body>
</html>
