function showError(message) {
    const errorPopup = document.getElementById("error-popup");
    const errorMessage = document.getElementById("error-message");
    errorMessage.textContent = message;
    errorPopup.classList.add("active");
}

function closeErrorPopup() {
    const errorPopup = document.getElementById("error-popup");
    errorPopup.classList.remove("active");
}

function validateForm() {
    const journalTitle = document.getElementById("journal_title").value;
    const date = document.getElementById("date").value;
    const moodChecked = document.querySelectorAll('input[name="mood[]"]:checked').length > 0;
    const tasks = document.getElementById("tasks").value;
    const reflection = document.getElementById("reflection").value;
    const entry = document.getElementById("entry").value;
    const weatherChecked = document.querySelectorAll('input[name="weather[]"]:checked').length > 0;
    const hoursSlept = parseInt(document.getElementById("hours_slept").value, 10);
    const exercise = document.getElementById("exercise").value;
    const gratitudeFilled = Array.from(document.querySelectorAll('input[name="gratitude[]"]')).some(input => input.value.trim() !== '');
    const waterIntake = document.getElementById("water_intake").value > 0;
    const rateDay = parseInt(document.getElementById("rate").value, 10);

    if (!journalTitle) {
        showError("Please fill in title fields!");
        return false;
    }

    if (!date) {
        showError("Please select a date!");
        return false;
    }

    if (!moodChecked) {
        showError("Please select a mood!");
        return false;
    }

    if (!weatherChecked) {
        showError("Please select weather!");
        return false;
    }

    if (exercise === "") {
        showError("Please select an exercise level!");
        return false;
    }

    if (!entry) {
        showError("Please fill in details of the day fields!");
        return false;
    }

    if (!gratitudeFilled) {
        showError("Please fill in gratitude fields!");
        return false;
    }

    if (!tasks) {
        showError("Please fill in tasks accomplished fields!");
        return false;
    }

    if (!reflection) {
        showError("Please fill in new learning fields!");
        return false;
    }

    if (!waterIntake) {
        showError("Please select your water intake!");
        return false;
    }

    return true;
}

function updateSliderValue(id, value) {
    const sliderValueElement = document.getElementById(id);
    sliderValueElement.textContent = value > 0 ? value : "Not selected";
}

function updateDay() {
    const dateInput = document.getElementById("date").value;
    const daySelect = document.getElementById("day");
    if (dateInput) {
        const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        const date = new Date(dateInput);
        const day = days[date.getDay()];
        daySelect.innerHTML = `<option value="${day}" selected>${day}</option>`;
    }
}

function toggleMenu() {
    document.querySelector(".menu").classList.toggle("active");
}

function incrementWaterIntake(count) {
    const hiddenInput = document.getElementById("water_intake");
    const displayValue = document.getElementById("waterIntakeValue");

    hiddenInput.value = count;
    displayValue.textContent = count + " bottles";

    const bottles = document.querySelectorAll(".water-bottle");
    bottles.forEach((bottle, index) => {
        bottle.style.opacity = index < count ? "1" : "0.3";
    });
}

window.addEventListener("scroll", function () {
    var header = document.querySelector("header");
    header.classList.toggle("sticky", window.scrollY > 0);
});

document.addEventListener('DOMContentLoaded', () => {
    const tagInput = document.getElementById('tag-input');
    const tagList = document.getElementById('tag-list');
    const tagsHidden = document.getElementById('tags-hidden');

    // Initialize tags from the hidden input value (useful for pre-filled tags)
    let tags = tagsHidden.value ? tagsHidden.value.split(',').map(tag => tag.trim()) : [];

    // Render the initial tags
    updateTags();

    // Add tag on Enter key press
    tagInput.addEventListener('keypress', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault(); // Prevent form submission
            const tag = tagInput.value.trim();
            if (tag && !tags.includes(tag)) {
                tags.push(tag);
                updateTags();
            }
            tagInput.value = ''; // Clear the input
        }
    });

    // Function to render tags and update the hidden input
    function updateTags() {
        tagList.innerHTML = ''; // Clear the existing tag list
        tags.forEach((tag, index) => {
            const tagElement = document.createElement('span');
            tagElement.className = 'tag';
            tagElement.textContent = tag;

            // Add a remove button for each tag
            const removeBtn = document.createElement('button');
            removeBtn.textContent = '×'; // Use × for better UX
            removeBtn.className = 'remove-tag';
            removeBtn.setAttribute('aria-label', `Remove ${tag}`);
            removeBtn.addEventListener('click', () => {
                tags.splice(index, 1);
                updateTags();
            });

            tagElement.appendChild(removeBtn);
            tagList.appendChild(tagElement);
        });

        // Update the hidden input with the joined tags
        tagsHidden.value = tags.join(',');
    }
});
