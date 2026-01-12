function validateForm() {
    return true; // HTML5 validation handles it
}

function previewEmail() {
    let name = document.getElementById("name").value;
    let position = document.getElementById("position").value;
    let status = document.querySelector('input[name="status"]:checked');

    if (!name || !position || !status) {
        alert("Please fill all fields to preview.");
        return;
    }

    let message = "";

    if (status.value === "selected") {
        message =
            `Dear ${name},

We are pleased to inform you that you have been selected for the position of ${position}.

Please reply to this email to confirm your acceptance.

Best regards,
HR Team`;
    } else {
        message =
            `Dear ${name},

Thank you for applying for the position of ${position}.

We regret to inform you that we have decided to move forward with other candidates.

Best regards,
HR Team`;
    }

    let previewBox = document.getElementById("previewBox");
    previewBox.style.display = "block";
    previewBox.textContent = message;
}