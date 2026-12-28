
function checkEligibility() {

    let unit = document.getElementById("unit").value;

    let ssc = parseFloat(document.getElementById("ssc").value);

    let hsc = parseFloat(document.getElementById("hsc").value);

    let group = document.getElementById("group").value;

    let result = document.getElementById("result");


    // Check empty fields

    if (
        unit === "" ||
        document.getElementById("ssc").value === "" ||
        document.getElementById("hsc").value === "" ||
        group === ""
    ) {

        result.innerHTML = "Please fill in all the fields.";

        result.className = "not-eligible";

        return;
    }


    // Check valid GPA

    if (
        ssc < 0 || ssc > 5 ||
        hsc < 0 || hsc > 5
    ) {

        result.innerHTML = "Please enter a valid GPA between 0 and 5.";

        result.className = "not-eligible";

        return;
    }


    // Set minimum GPA

    let requiredGPA = 3.50;


    // Final eligibility check

    if (
        ssc >= requiredGPA &&
        hsc >= requiredGPA
    ) {

        result.innerHTML =
            "You are ELIGIBLE to apply for " + unit + " Unit!";

        result.className = "eligible";

    }

    else {

        result.innerHTML =
            "You are NOT ELIGIBLE to apply. Minimum SSC GPA: 3.50 and HSC GPA: 3.50 required.";

        result.className = "not-eligible";

    }

}



// Apply Button

function applyNow() {

    let result = document.getElementById("result");

    if (!result.classList.contains("eligible")) {

        alert("Please check your eligibility first.");

        return;

    }

    alert("You are eligible! Proceed to the Dhaka University application process.");

}



// Back Button

function goBack() {

    window.location.href = "publicDashboard.html";

}
