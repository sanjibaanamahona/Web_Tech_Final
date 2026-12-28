
const unit = document.getElementById("unit");
const ssc = document.getElementById("ssc");
const hsc = document.getElementById("hsc");
const group = document.getElementById("group");
const result = document.getElementById("result");
const applyBtn = document.getElementById("applyBtn");

function checkEligibility() {

    const selectedUnit = unit.value;
    const sscGPA = parseFloat(ssc.value);
    const hscGPA = parseFloat(hsc.value);
    const selectedGroup = group.value;

    result.innerHTML = "";
    result.className = "";
    applyBtn.disabled = true;

    if (
        selectedUnit === "" ||
        ssc.value === "" ||
        hsc.value === "" ||
        selectedGroup === ""
    ) {
        result.innerHTML = "Please fill in all fields.";
        result.className = "not-eligible";
        return;
    }

    if (
        sscGPA < 0 || sscGPA > 5 ||
        hscGPA < 0 || hscGPA > 5
    ) {
        result.innerHTML = "Please enter a valid GPA between 0 and 5.";
        result.className = "not-eligible";
        return;
    }

    let requiredSSC;
    let requiredHSC;

    if (selectedGroup === "Science") {
        requiredSSC = 4.50;
        requiredHSC = 4.50;
    } else {
        requiredSSC = 4.00;
        requiredHSC = 4.00;
    }

    if (sscGPA >= requiredSSC && hscGPA >= requiredHSC) {

        result.innerHTML =
            "Congratulations! You meet the minimum GPA requirements for " +
            selectedUnit + " Unit.";

        result.className = "eligible";
        applyBtn.disabled = false;

    } else {

        result.innerHTML =
            "Sorry! You do not meet the minimum GPA requirements. " +
            "Required SSC GPA: " + requiredSSC +
            ", Required HSC GPA: " + requiredHSC + ".";

        result.className = "not-eligible";
    }
}

unit.addEventListener("change", checkEligibility);
ssc.addEventListener("input", checkEligibility);
hsc.addEventListener("input", checkEligibility);
group.addEventListener("change", checkEligibility);

applyBtn.addEventListener("click", function () {
    alert("You are eligible to apply for BUP admission!");
});
