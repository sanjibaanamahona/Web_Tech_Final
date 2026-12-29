
<?php
require_once __DIR__ . "/db_connect.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    if (empty($date)) {
        return "Not Provided";
    }

    $timestamp = strtotime($date);
    return $timestamp ? date("d F Y", $timestamp) : "Not Provided";
}

// CKRUET has PublicUniID = 3
$sql = "SELECT * FROM Public_Uni WHERE PublicUniID = 3";
$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

$university = $result->fetch_assoc();

if (!$university) {
    die("CKRUET information not found in database.");
}

// Required GPA values
$requiredSSC = (float) trim($university['Required SSC GPA']);
$requiredHSC = (float) trim($university['Required HSC GPA']);

// Department-wise seats
$departmentSeats = array_filter(
    array_map('trim', explode(',', (string)$university['Department Wise Seats']))
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($university['University Name']); ?> - Admission Orbit</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- University Header -->

    <div class="hero">

        <a href="publicDashboard.html" class="back-link">
            ← Back to all universities
        </a>

        <br>

        <div class="university-type">
            PUBLIC
        </div>

        <h1>
            <?php echo e($university['University Name']); ?>
        </h1>

    </div>


    <!-- Main Container -->

    <div class="container">

        <!-- Information Cards -->

        <div class="stats-grid">

            <div class="stat-card">
                <h4>APPLICATION DEADLINE</h4>
                <p>
                    <?php echo formatDate($university['Application Ending Date']); ?>
                </p>
            </div>

            <div class="stat-card">
                <h4>APPLICATION FEE</h4>
                <p>
                    <?php
                    echo !empty($university['Application Fees'])
                        ? e($university['Application Fees'])
                        : "Not Provided";
                    ?>
                </p>
            </div>

            <div class="stat-card">
                <h4>APPLICATION OPENS</h4>
                <p>
                    <?php echo formatDate($university['Application Starting Date']); ?>
                </p>
            </div>

            <div class="stat-card">
                <h4>ADMISSION TEST</h4>
                <p>
                    <?php echo e($university['Exam Format']); ?>
                </p>
            </div>

        </div>


        <!-- Main Content -->

        <div class="content-grid">

            <!-- University Details Section -->

            <div class="details-card">

                <!-- About -->

                <div class="section-item">

                    <h3>ABOUT</h3>

                    <p>
                        University Name:
                        <?php echo e($university['University Name']); ?>
                    </p>

                </div>


                <!-- Application Period -->

                <div class="section-item">

                    <h3>APPLICATION PERIOD</h3>

                    <p>
                        <?php echo formatDate($university['Application Starting Date']); ?>
                        to
                        <?php echo formatDate($university['Application Ending Date']); ?>
                    </p>

                </div>


                <!-- GPA Requirements -->

                <div class="section-item">

                    <h3>ADMISSION REQUIREMENTS</h3>

                    <p>
                        Required SSC GPA:
                        <?php echo e($university['Required SSC GPA']); ?>
                    </p>

                    <p>
                        Required HSC GPA:
                        <?php echo e($university['Required HSC GPA']); ?>
                    </p>

                </div>


                <!-- Admission Test -->

                <div class="section-item">

                    <h3>ADMISSION TEST</h3>

                    <p>
                        Exam Format:
                        <?php echo e($university['Exam Format']); ?>
                    </p>

                    <p>
                        Exam Marks:
                        <?php echo e($university['Exam Marks']); ?>
                    </p>

                    <p>
                        Subjects:
                        <?php echo e($university['Exam Subjects']); ?>
                    </p>

                </div>


                <!-- Units -->

                <div class="section-item">

                    <h3>ADMISSION UNITS</h3>

                    <p>
                        <?php echo e($university['Exam Units']); ?>
                    </p>

                </div>


                <!-- Other Information -->

                <div class="section-item">

                    <h3>UNIVERSITY INFORMATION</h3>

                    <p>
                        Total Seats:
                        <?php echo e($university['Available Seats']); ?>
                    </p>

                    <p>
                        District:
                        <?php echo e($university['District']); ?>
                    </p>

                    <?php if (!empty(trim((string)$university['Scholarship/Waivers']))): ?>
                        <p>
                            Scholarship / Waivers:
                            <?php echo e($university['Scholarship/Waivers']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty(trim((string)$university['Others']))): ?>
                        <p>
                            Other Information:
                            <?php echo e($university['Others']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty(trim((string)$university['Additional Information']))): ?>
                        <p>
                            Additional Information:
                            <?php echo e($university['Additional Information']); ?>
                        </p>
                    <?php endif; ?>

                </div>


                <!-- Departments -->

                <div class="section-item">

                    <h3>DEPARTMENT-WISE SEATS</h3>

                    <div class="department-list">

                        <?php if (!empty($departmentSeats)): ?>

                            <?php foreach ($departmentSeats as $department): ?>

                                <p><?php echo e($department); ?></p>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>Not Provided</p>

                        <?php endif; ?>

                    </div>

                </div>

            </div>


            <!-- Eligibility Section -->

            <div
                class="eligibility"
                id="eligibility"
                data-required-ssc="<?php echo e($requiredSSC); ?>"
                data-required-hsc="<?php echo e($requiredHSC); ?>"
            >

                <h3>Check Your Eligibility</h3>

                <p>
                    Enter your results to see whether you may be
                    eligible to apply for CKRUET admission.
                </p>


                <!-- Admission Unit -->

                <div class="input-group">

                    <label for="unit">ADMISSION UNIT</label>

                    <select id="unit">

                        <option value="">Select Unit</option>

                        <option value="Ka">Ka Unit</option>

                        <option value="Kha">Kha Unit</option>

                    </select>

                </div>


                <!-- SSC GPA -->

                <div class="input-group">

                    <label for="ssc">SSC GPA</label>

                    <input
                        type="number"
                        id="ssc"
                        placeholder="5.00"
                        min="0"
                        max="5"
                        step="0.01"
                    >

                </div>


                <!-- HSC GPA -->

                <div class="input-group">

                    <label for="hsc">HSC GPA</label>

                    <input
                        type="number"
                        id="hsc"
                        placeholder="5.00"
                        min="0"
                        max="5"
                        step="0.01"
                    >

                </div>


                <!-- Group -->

                <div class="input-group">

                    <label for="group">GROUP</label>

                    <select id="group">

                        <option value="">Select Your Group</option>

                        <option value="Science">Science</option>

                        <option value="Business Studies">
                            Business Studies
                        </option>

                        <option value="Humanities">Humanities</option>

                    </select>

                </div>


                <!-- Eligibility Result -->

                <div id="result"></div>


                <!-- Check Eligibility Button -->

                <button
                    type="button"
                    onclick="checkEligibility()"
                >
                    Check Eligibility
                </button>

            </div>

        </div>


        <!-- Bottom Buttons -->

        <div class="buttons">

            <button
                type="button"
                class="apply"
                onclick="applyNow()"
            >
                Apply
            </button>

            <button
                type="button"
                class="back"
                onclick="goBack()"
            >
                Back
            </button>

        </div>

    </div>


    <script src="ruet.js"></script>

</body>

</html>

<?php
$conn->close();
?>
