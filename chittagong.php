
<?php
require_once __DIR__ . "/db_connect.php";

// Get University of Chittagong information from database
$sql = "SELECT * FROM Public_Uni
        WHERE TRIM(`University Name`) = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query failed: " . $conn->error);
}

$universityName = "CKRUET";

$stmt->bind_param("s", $universityName);
$stmt->execute();

$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    die("University of Chittagong information not found.");
}

$university = $result->fetch_assoc();

$stmt->close();
$conn->close();


// Escape output
function e($value) {
    return htmlspecialchars(
        trim((string)($value ?? "")),
        ENT_QUOTES,
        "UTF-8"
    );
}


// Format dates
function formatDate($date) {

    if (empty($date)) {
        return "Not announced";
    }

    $timestamp = strtotime($date);

    return $timestamp
        ? date("d F Y", $timestamp)
        : "Not announced";
}


// Extract GPA requirement for a particular unit
function extractUnitGPA($text, $unit) {

    $text = (string)$text;

    // Format example: 4.00(A Unit), 3.50(B Unit)
    preg_match_all(
        '/([0-9]+(?:\.[0-9]+)?)\s*\(([^)]*)\)/i',
        $text,
        $matches,
        PREG_SET_ORDER
    );

    foreach ($matches as $match) {

        $gpa = $match[1];
        $unitLabel = $match[2];

        $pattern = '/(?<![A-Z0-9])' .
                   preg_quote($unit, '/') .
                   '(?![A-Z0-9])/i';

        if (preg_match($pattern, $unitLabel)) {
            return (float)$gpa;
        }
    }

    // Alternative format: A Unit: 4.00
    $pattern = '/\b' .
               preg_quote($unit, '/') .
               '\s*Unit\s*[:=-]\s*([0-9]+(?:\.[0-9]+)?)/i';

    if (preg_match($pattern, $text, $matches)) {
        return (float)$matches[1];
    }

    return null;
}


// Extract admission units from database
$units = [];

$unitText = (string)($university["Exam Units"] ?? "");

preg_match_all(
    '/\b(B1|B2|D1|A|B|C|D)\b/i',
    $unitText,
    $unitMatches
);

if (!empty($unitMatches[0])) {

    $units = array_values(
        array_unique(
            array_map(
                'strtoupper',
                $unitMatches[0]
            )
        )
    );
}


// Extract GPA requirements for each unit
$sscRequirements = [];
$hscRequirements = [];

foreach ($units as $unit) {

    $sscRequirements[$unit] = extractUnitGPA(
        $university["Required SSC GPA"],
        $unit
    );

    $hscRequirements[$unit] = extractUnitGPA(
        $university["Required HSC GPA"],
        $unit
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>University of Chittagong - Admission Orbit</title>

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
            <?= e($university["University Name"]) ?>
        </h1>

    </div>


    <!-- Main Container -->

    <div class="container">


        <!-- Information Cards -->

        <div class="stats-grid">


            <div class="stat-card">

                <h4>APPLICATION DEADLINE</h4>

                <p>
                    <?= formatDate($university["Application Ending Date"]) ?>
                </p>

            </div>


            <div class="stat-card">

                <h4>APPLICATION FEE</h4>

                <p>
                    <?= e($university["Application Fees"]) ?>
                </p>

            </div>


            <div class="stat-card">

                <h4>APPLICATION OPENS</h4>

                <p>
                    <?= formatDate($university["Application Starting Date"]) ?>
                </p>

            </div>


            <div class="stat-card">

                <h4>ADMISSION TEST</h4>

                <p>
                    <?= e($university["Exam Format"]) ?>
                </p>

            </div>


        </div>



        <!-- Main Content -->

        <div class="content-grid">


            <!-- University Details -->

            <div class="details-card">


                <!-- About -->

                <div class="section-item">

                    <h3>ABOUT</h3>

                    <p>
                        University of Chittagong is a public university
                        located in <?= e($university["District"]) ?>,
                        Bangladesh.
                    </p>

                </div>



                <!-- Application Period -->

                <div class="section-item">

                    <h3>APPLICATION PERIOD</h3>

                    <p>
                        <?= formatDate($university["Application Starting Date"]) ?>
                        to
                        <?= formatDate($university["Application Ending Date"]) ?>
                    </p>

                </div>



                <!-- Admission Requirements -->

                <div class="section-item">

                    <h3>ADMISSION REQUIREMENTS</h3>

                    <?php foreach ($units as $unit): ?>

                        <p>
                            <strong><?= e($unit) ?> Unit:</strong>

                            SSC GPA:
                            <?= $sscRequirements[$unit] !== null
                                ? e(number_format($sscRequirements[$unit], 2))
                                : "Not available" ?>

                            ,

                            HSC GPA:
                            <?= $hscRequirements[$unit] !== null
                                ? e(number_format($hscRequirements[$unit], 2))
                                : "Not available" ?>
                        </p>

                    <?php endforeach; ?>

                    <?php if (empty($units)): ?>

                        <p>
                            <?= e($university["Required SSC GPA"]) ?>
                        </p>

                        <p>
                            <?= e($university["Required HSC GPA"]) ?>
                        </p>

                    <?php endif; ?>

                    <p>
                        <?= e($university["Additional Information"]) ?>
                    </p>

                </div>



                <!-- Admission Test -->

                <div class="section-item">

                    <h3>ADMISSION TEST</h3>

                    <p>
                        Exam Format:
                        <?= e($university["Exam Format"]) ?>
                    </p>

                    <p>
                        Total Marks:
                        <?= e($university["Exam Marks"]) ?>
                    </p>

                </div>



                <!-- Admission Units -->

                <div class="section-item">

                    <h3>ADMISSION UNITS</h3>

                    <?php foreach ($units as $unit): ?>

                        <p>
                            <?= e($unit) ?> Unit
                        </p>

                    <?php endforeach; ?>

                </div>



                <!-- Application Fees -->

                <div class="section-item">

                    <h3>APPLICATION FEES</h3>

                    <p>
                        <?= e($university["Application Fees"]) ?>
                    </p>

                </div>



                <!-- Examination Subjects -->

                <div class="section-item">

                    <h3>EXAMINATION SUBJECTS</h3>

                    <p>
                        <?= nl2br(e($university["Exam Subjects"])) ?>
                    </p>

                </div>



                <!-- Available Seats -->

                <div class="section-item">

                    <h3>AVAILABLE SEATS</h3>

                    <p>
                        Total Seats:
                        <?= e($university["Available Seats"]) ?>
                    </p>

                </div>



                <!-- Departments -->

                <div class="section-item">

                    <h3>AVAILABLE DEPARTMENTS</h3>

                    <div class="department-list">

                        <p>
                            <?= nl2br(e($university["Department Wise Seats"])) ?>
                        </p>

                    </div>

                </div>



                <!-- University Information -->

                <div class="section-item">

                    <h3>UNIVERSITY INFORMATION</h3>

                    <p>
                        District:
                        <?= e($university["District"]) ?>
                    </p>

                    <p>
                        Total Seats:
                        <?= e($university["Available Seats"]) ?>
                    </p>

                    <p>
                        Total Units:
                        <?= count($units) ?>
                    </p>

                </div>



                <!-- Other Information -->

                <?php if (!empty(trim($university["Others"] ?? ""))): ?>

                    <div class="section-item">

                        <h3>OTHER INFORMATION</h3>

                        <p>
                            <?= nl2br(e($university["Others"])) ?>
                        </p>

                    </div>

                <?php endif; ?>



                <!-- Scholarship Information -->

                <?php if (!empty(trim($university["Scholarship/Waivers"] ?? ""))): ?>

                    <div class="section-item">

                        <h3>SCHOLARSHIP / WAIVERS</h3>

                        <p>
                            <?= nl2br(e($university["Scholarship/Waivers"])) ?>
                        </p>

                    </div>

                <?php endif; ?>


            </div>



            <!-- Eligibility Checker -->

            <div class="eligibility">

                <h3>Check Your Eligibility</h3>

                <p>
                    Enter your academic results and select your
                    admission unit to check your eligibility
                    for the University of Chittagong.
                </p>



                <!-- Admission Unit -->

                <div class="input-group">

                    <label for="unit">
                        ADMISSION UNIT
                    </label>

                    <select id="unit">

                        <option value="">
                            Select Unit
                        </option>

                        <?php foreach ($units as $unit): ?>

                            <option value="<?= e($unit) ?>">
                                <?= e($unit) ?> Unit
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>



                <!-- SSC GPA -->

                <div class="input-group">

                    <label for="ssc">
                        SSC GPA
                    </label>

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

                    <label for="hsc">
                        HSC GPA
                    </label>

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

                    <label for="group">
                        GROUP
                    </label>

                    <select id="group">

                        <option value="">
                            Select Your Group
                        </option>

                        <option value="Science">
                            Science
                        </option>

                        <option value="Humanities">
                            Humanities
                        </option>

                        <option value="Commerce">
                            Commerce
                        </option>

                    </select>

                </div>



                <!-- Database GPA Requirements -->

                <div
                    id="gpaRequirements"

                    <?php foreach ($units as $unit): ?>

                        data-<?= strtolower($unit) ?>-ssc="<?= $sscRequirements[$unit] !== null ? e($sscRequirements[$unit]) : "" ?>"

                        data-<?= strtolower($unit) ?>-hsc="<?= $hscRequirements[$unit] !== null ? e($hscRequirements[$unit]) : "" ?>"

                    <?php endforeach; ?>

                ></div>



                <!-- Result -->

                <div id="result"></div>



                <!-- Check Eligibility -->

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



    <!-- JavaScript -->

    <script src="chittagong.js"></script>

</body>

</html>
