// ===============================
// Volunteer Form Validation
// ===============================

function validateVolunteerForm() {

    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let phone = document.getElementById("phone");
    let department = document.getElementById("department");
    let year = document.getElementById("year");

    if (name && name.value.trim() === "") {
        alert("Name is required.");
        name.focus();
        return false;
    }

    if (email && email.value.trim() === "") {
        alert("Email is required.");
        email.focus();
        return false;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email && !emailPattern.test(email.value.trim())) {
        alert("Enter a valid email address.");
        email.focus();
        return false;
    }

    const phonePattern = /^[0-9]{10}$/;

    if (phone && !phonePattern.test(phone.value.trim())) {
        alert("Phone number must contain exactly 10 digits.");
        phone.focus();
        return false;
    }

    if (department && department.value.trim() === "") {
        alert("Department is required.");
        department.focus();
        return false;
    }

    if (year && year.value === "") {
        alert("Please select the year.");
        year.focus();
        return false;
    }

    return true;
}

// ===============================
// Activity Form Validation
// ===============================

function validateActivityForm() {

    let activityName = document.getElementById("activity_name");
    let description = document.getElementById("description");
    let activityDate = document.getElementById("activity_date");
    let location = document.getElementById("location");

    if (activityName && activityName.value.trim() === "") {
        alert("Activity Name is required.");
        activityName.focus();
        return false;
    }

    if (description && description.value.trim() === "") {
        alert("Description is required.");
        description.focus();
        return false;
    }

    if (activityDate && activityDate.value === "") {
        alert("Please select an activity date.");
        activityDate.focus();
        return false;
    }

    let today = new Date();
    today.setHours(0, 0, 0, 0);

    let selectedDate = new Date(activityDate.value);

    if (activityDate && selectedDate < today) {
        alert("Activity date cannot be in the past.");
        activityDate.focus();
        return false;
    }

    if (location && location.value.trim() === "") {
        alert("Location is required.");
        location.focus();
        return false;
    }

    return true;
}

// ===============================
// Participation Form Validation
// ===============================

function validateParticipationForm() {

    let volunteer = document.getElementById("volunteer_id");
    let activity = document.getElementById("activity_id");
    let status = document.getElementById("status");

    if (volunteer && volunteer.value === "") {
        alert("Please select a volunteer.");
        volunteer.focus();
        return false;
    }

    if (activity && activity.value === "") {
        alert("Please select an activity.");
        activity.focus();
        return false;
    }

    if (status && status.value === "") {
        alert("Please select a status.");
        status.focus();
        return false;
    }

    return true;
}

// ===============================
// Delete Confirmation
// ===============================

function confirmDelete(message = "Are you sure you want to delete this record?") {
    return confirm(message);
}