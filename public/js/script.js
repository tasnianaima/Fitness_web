function openForm() {
    const popup = document.getElementById("registerPopup");
    if (popup) {
        popup.style.display = "flex";
    }
}

function closeForm() {
    const popup = document.getElementById("registerPopup");
    if (popup) {
        popup.style.display = "none";
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const bmiBtn = document.getElementById("bmiBtn");
    const heightInput = document.getElementById("height");
    const weightInput = document.getElementById("weight");
    const bmiResult = document.getElementById("bmiResult");
    const bmiValue = document.getElementById("bmiValue");
    const bmiStatus = document.getElementById("bmiStatus");
    const bmiAdvice = document.getElementById("bmiAdvice");
    const bmiError = document.getElementById("bmiError");

    if (bmiBtn) {
        bmiBtn.addEventListener("click", function () {
            const height = parseFloat(heightInput.value);
            const weight = parseFloat(weightInput.value);

            bmiError.textContent = "";
            bmiResult.style.display = "none";

            if (!height || !weight || height <= 0 || weight <= 0) {
                bmiError.textContent = "Please enter valid height and weight.";
                return;
            }

            const heightInMeter = height / 100;
            const bmi = weight / (heightInMeter * heightInMeter);

            let status = "";
            let advice = "";

            if (bmi < 18.5) {
                status = "Underweight";
                advice = "You may need a balanced diet and proper fitness plan.";
            } else if (bmi >= 18.5 && bmi <= 24.9) {
                status = "Healthy";
                advice = "Great job. Maintain your healthy lifestyle.";
            } else if (bmi >= 25 && bmi <= 29.9) {
                status = "Overweight";
                advice = "Try regular exercise and a controlled diet plan.";
            } else {
                status = "Obese";
                advice = "Consult a doctor or trainer for a proper health plan.";
            }

            bmiValue.textContent = bmi.toFixed(2);
            bmiStatus.textContent = status;
            bmiAdvice.textContent = advice;

            bmiResult.style.display = "block";
        });
    }

    const registerForm = document.getElementById("registerForm");
    const msg = document.getElementById("msg");

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();

            if (name === "" || email === "") {
                msg.style.color = "red";
                msg.textContent = "Please fill all required fields.";
                return;
            }

            msg.style.color = "lightgreen";
            msg.textContent = "Registration successful!";
            registerForm.reset();

            setTimeout(() => {
                closeForm();
                msg.textContent = "";
            }, 1500);
        });
    }
});