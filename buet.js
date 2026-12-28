
function checkEligibility() {

    let ssc = parseFloat(document.getElementById("ssc").value);
    let hsc = parseFloat(document.getElementById("hsc").value);

    let group = document.getElementById("group").value;

    let result = document.getElementById("result");

    if (
        document.getElementById("ssc").value === "" ||
        document.getElementById("hsc").value === "" ||
        group === ""
    ) {
        result.innerHTML = "Please fill in all the fields.";
        result.className = "not-eligible";
        return;
    }

    if (ssc < 0 || ssc > 5 || hsc < 0 || hsc > 5) {
        result.innerHTML = "Please enter a valid GPA between 0 and 5.";
        result.className = "not-eligible";
        return;
    }

    if (ssc >= 4.00 && hsc >= 5.00 && group === "Science") {

        result.innerHTML = "You are ELIGIBLE to apply!";
        result.className = "eligible";

    } else {

        result.innerHTML = "You are NOT ELIGIBLE to apply.";
        result.className = "not-eligible";

    }
}

function applyNow() {

    let result = document.getElementById("result");

    if (!result.classList.contains("eligible")) {
        alert("Please check your eligibility first.");
        return;
    }

    alert("You are eligible! Proceed to the application process.");

}

function goBack() {
    window.location.href = "publicDashboard.html";
}
