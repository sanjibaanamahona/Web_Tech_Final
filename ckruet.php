
<?php
include "../db_connect.php";

// Fetch CUET information from database
$sql = "SELECT * FROM Public_Uni WHERE PublicUniID = 3";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("CUET information not found in database.");
}

$uni = mysqli_fetch_assoc($result);

// Format dates
$startDate = !empty($uni['Application Starting Date'])
    ? date("d F Y", strtotime($uni['Application Starting Date']))
    : "Not Provided";

$endDate = !empty($uni['Application Ending Date'])
    ? date("d F Y", strtotime($uni['Application Ending Date']))
    : "Not Provided";

// Helper function
function showData($value) {
    $value = trim((string)$value);
    return $value !== "" && strtolower($value) !== "null"
        ? htmlspecialchars($value)
        : "Not Provided";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUET - Admission Orbit</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="hero">

    <a href="../publicDashboard.html" class="back-link">
        ← Back to all universities
    </a>

    <br>

    <div class="university-type">PUBLIC</div>

    <h1>Chittagong University of Engineering & Technology</h1>

</div>

<div class="container">

    <!-- Information Cards -->

    <div class="stats-grid">

        <div class="stat-card">
            <h4>APPLICATION DEADLINE</h4>
            <p><?php echo $endDate; ?></p>
        </div>

        <div class="stat-card">
            <h4>APPLICATION FEE</h4>
            <p><?php echo showData($uni['Application Fees']); ?></p>
        </div>

        <div class="stat-card">
            <h4>APPLICATION OPENS</h4>
            <p><?php echo $startDate; ?></p>
        </div>

        <div class="stat-card">
            <h4>ADMISSION TEST</h4>
            <p><?php echo showData($uni['Exam Format']); ?></p>
        </div>

    </div>

    <!-- Main Content -->

    <div class="content-grid">

        <div class="details-card">

            <div class="section-item">
                <h3>ABOUT</h3>
                <p>
                    Chittagong University of Engineering & Technology
                    (CUET) is a public engineering university
                    located in Bangladesh.
                </p>
            </div>

            <div class="section-item">
                <h3>APPLICATION PERIOD</h3>
                <p>
                    <?php echo $startDate . " to " . $endDate; ?>
                </p>
            </div>

            <div class="section-item">
                <h3>ADMISSION REQUIREMENTS</h3>
                <p>
                    Minimum SSC GPA:
                    <?php echo showData($uni['Required SSC GPA']); ?>
                </p>
                <p>
                    Minimum HSC GPA:
                    <?php echo showData($uni['Required HSC GPA']); ?>
                </p>
            </div>

            <div class="section-item">
                <h3>ADMISSION TEST</h3>
                <p>
                    Exam Format:
                    <?php echo showData($uni['Exam Format']); ?>
                </p>
                <p>
                    Exam Marks:
                    <?php echo showData($uni['Exam Marks']); ?>
                </p>
            </div>

            <div class="section-item">
                <h3>ADMISSION UNITS</h3>
                <p><?php echo showData($uni['Exam Units']); ?></p>
            </div>

            <div class="section-item">
                <h3>APPLICATION FEES</h3>
                <p><?php echo showData($uni['Application Fees']); ?></p>
            </div>

            <div class="section-item">
                <h3>EXAMINATION SUBJECTS</h3>
                <p><?php echo showData($uni['Exam Subjects']); ?></p>
            </div>

            <div class="section-item">
                <h3>AVAILABLE SEATS</h3>
                <p><?php echo showData($uni['Available Seats']); ?></p>
            </div>

            <div class="section-item">
                <h3>DEPARTMENT-WISE SEATS</h3>
                <p><?php echo showData($uni['Department Wise Seats']); ?></p>
            </div>

            <div class="section-item">
                <h3>UNIVERSITY INFORMATION</h3>
                <p>
                    District:
                    <?php echo showData($uni['District']); ?>
                </p>
                <p>
                    Additional Information:
                    <?php echo showData($uni['Additional Information']); ?>
                </p>
                <p>
                    Others:
                    <?php echo showData($uni['Others']); ?>
                </p>
            </div>

        </div>

        <!-- Eligibility Checker -->

        <div class="eligibility">

            <h3>Check Your Eligibility</h3>

            <p>
                Enter your academic results and select your
                admission unit to check whether you are
                eligible to apply.
            </p>

            <div class="input-group">
                <label for="unit">ADMISSION UNIT</label>

                <select id="unit">
                    <option value="">Select Unit</option>
                    <option value="Ka">Ka Unit</option>
                    <option value="Kha">Kha Unit</option>
                </select>
            </div>

            <div class="input-group">
                <label for="ssc">SSC GPA</label>
                <input type="number" id="ssc"
                       placeholder="5.00"
                       min="0" max="5" step="0.01">
            </div>

            <div class="input-group">
                <label for="hsc">HSC GPA</label>
                <input type="number" id="hsc"
                       placeholder="5.00"
                       min="0" max="5" step="0.01">
            </div>

            <div class="input-group">
                <label for="group">GROUP</label>

                <select id="group">
                    <option value="">Select Your Group</option>
                    <option value="Science">Science</option>
                    <option value="Humanities">Humanities</option>
                    <option value="Commerce">Commerce</option>
                </select>
            </div>

            <div id="result"></div>

            <button type="button" onclick="checkEligibility()">
                Check Eligibility
            </button>

        </div>

    </div>

    <!-- Bottom Buttons -->

    <div class="buttons">

        <button type="button" class="apply" onclick="applyNow()">
            Apply
        </button>

        <button type="button" class="back"
                onclick="window.location.href='../publicDashboard.html'">
            Back
        </button>

    </div>

</div>

<!-- Pass database requirements to JavaScript -->

<script>
    const admissionData = {
        ssc: <?php echo json_encode((float)$uni['Required SSC GPA']); ?>,
        hsc: <?php echo json_encode((float)$uni['Required HSC GPA']); ?>,
        applicationUrl: "https://cuet.ac.bd/"
    };
</script>

<script src="cuet.js"></script>

</body>
</html>
