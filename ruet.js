
function checkEligibility() {

    let unit = document.getElementById("unit").value;

    let ssc = parseFloat(document.getElementById("ssc").value);

    let hsc = parseFloat(document.getElementById("hsc").value);

    let group = document.getElementById("group").value;

    let result = document.getElementById("result");


    // Check Empty Fields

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


    // Check Valid GPA

    if (
        ssc < 0 || ssc > 5 ||
        hsc < 0 || hsc > 5
    ) {

        result.innerHTML =
            "Please enter a valid GPA between 0 and 5.";

        result.className = "not-eligible";

        return;
    }


    // Check Academic Group

    if (group !== "Science") {

        result.innerHTML =
            "Sorry! Only Science group students can apply.";

        result.className = "not-eligible";

        return;
    }


    // Required GPA

    let requiredSSC = 4.00;

    let requiredHSC = 4.00;


    // Final Eligibility Check

    if (
        ssc >= requiredSSC &&
        hsc >= requiredHSC
    ) {

        result.innerHTML =
            "Congratulations! You meet the minimum GPA requirements for " +
            unit + " Unit.";

        result.className = "eligible";

    }

    else {

        result.innerHTML =
            "Sorry! You are NOT ELIGIBLE to apply. " +
            "Required SSC GPA: 4.00, Required HSC GPA: 4.00.";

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

    alert(
        "You meet the minimum GPA requirements for RUET admission!"
    );

}



// Back Button

function goBack() {

    window.location.href = "../publicDashboard.html";

}
