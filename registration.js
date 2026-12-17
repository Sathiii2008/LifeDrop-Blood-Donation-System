const steps = document.querySelectorAll(".form-step");

const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");
const submitBtn = document.getElementById("submitBtn");

const stepText = document.getElementById("stepText");
const progressPercent = document.getElementById("progressPercent");
const progressFill = document.getElementById("progressFill");

let currentStep = 0;

function showStep(index) {

    steps.forEach((step, i) => {
        step.hidden = i !== index;
    });

    const progress = ((index + 1) / steps.length) * 100;

    stepText.textContent = `Step ${index + 1} of ${steps.length}`;

    progressPercent.textContent = `${Math.round(progress)}%`;

    progressFill.style.width = `${progress}%`;

    prevBtn.hidden = index === 0;

    nextBtn.hidden = index === steps.length - 1;

    submitBtn.hidden = index !== steps.length - 1;
}

function validateCurrentStep() {

    const currentFields = steps[currentStep].querySelectorAll(
        "input, select, textarea"
    );

    for (const field of currentFields) {

        if (field.type === "radio") {

            const radioGroup = steps[currentStep].querySelectorAll(
                `input[name="${field.name}"]`
            );

            if (![...radioGroup].some(radio => radio.checked)) {
                alert("Please select an option.");
                return false;
            }

        } else if (!field.checkValidity()) {

            field.reportValidity();
            return false;
        }
    }

    return true;
}

nextBtn.addEventListener("click", () => {

    if (!validateCurrentStep()) {
        return;
    }

    if (currentStep < steps.length - 1) {
        currentStep++;
        showStep(currentStep);
    }

});

prevBtn.addEventListener("click", () => {

    if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
    }

});

document.getElementById("donorForm").addEventListener(
    "submit",
    function(event) {

        if (!validateCurrentStep()) {
            event.preventDefault();
            return;
        }

        const dob = new Date(this.dob.value);
        const today = new Date();

        let age = today.getFullYear() - dob.getFullYear();

        const monthDifference = today.getMonth() - dob.getMonth();

        if (
            monthDifference < 0 ||
            (monthDifference === 0 && today.getDate() < dob.getDate())
        ) {
            age--;
        }

        if (!this.dob.value || age < 18) {
            event.preventDefault();
            alert("Registration is available for adults aged 18 and above.");
            return;
        }

        // Allow form submission to PHP backend.
    }
);

showStep(currentStep);