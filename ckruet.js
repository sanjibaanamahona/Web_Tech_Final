
// Check Eligibility Function

function checkEligibility() {

    // Get Input Values

    let unit = document.getElementById("unit").value;

    let ssc = parseFloat(document.getElementById("ssc").value);

    let hsc = parseFloat(document.getElementById("hsc").value);

    let group = document.getElementById("group").value;

    let result = document.getElementById("result");


    // Check Empty Fields

    if (unit === "" || document.getElementById("ssc").value === "" ||
        document.getElementById("hsc").value === "" || group === "") {

        result.innerHTML = "Please fill in all fields.";

        result.style.color = "red";

        return;
    }


    // Check Invalid GPA

    if (ssc < 0 || ssc > 5 || hsc < 0 || hsc > 5) {

        result.innerHTML = "Please enter a valid GPA between 0 and 5.";

        result.style.color = "red";

        return;
    }


    // Check Academic Group

    if (group !== "Science") {

        result.innerHTML = "You must be from Science group to apply to CUET.";

        result.style.color = "red";

        return;
    }


    // Check GPA Requirements

    if (ssc < 4.00 || hsc < 4.00) {

        result.innerHTML = "Sorry! You are not eligible for CUET admission.";

        result.style.color = "red";

        return;
    }


    // Eligible Result

    result.innerHTML = "Congratulations! You are eligible to apply to CUET.";

    result.style.color = "green";

}


// Apply Now Function

function applyNow() {

    let result = document.getElementById("result");

    if (result.innerHTML.includes("eligible to apply")) {

        window.open("https://cuet.ac.bd/", "_blank");

    }

    else {

        result.innerHTML = "Please check your eligibility first.";

        result.style.color = "red";

    }

}


// Back Function

function goBack() {

    window.location.href = "../publicDashboard.html";

}
