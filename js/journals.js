window.addEventListener("scroll", function () {
    var header = document.querySelector("header");
    header.classList.toggle("sticky", window.scrollY > 0);
});

function toggleMenu() {
    var menuToggle = document.querySelector(".toggle");
    var menu = document.querySelector(".menu");
    menuToggle.classList.toggle("active");
    menu.classList.toggle("active");
}

window.addEventListener('DOMContentLoaded', () => {
    // Check if errorMessages exists and display it
    if (typeof errorMessages !== "undefined" && errorMessages.length > 0) {
        alert(errorMessages.join("\n"));
    }
});

// Get references to modal elements
var modal = document.getElementById("deleteModal");
var confirmButton = document.getElementById("confirmDelete");
var cancelButton = document.getElementById("cancelDelete");

var deleteIndex;

// Show modal and store the delete index
function showModal(index) {
    deleteIndex = index; // Store the index of the entry to delete
    modal.style.display = "flex"; // Display the modal
}

// Close the modal when Cancel is clicked
cancelButton.addEventListener("click", function() {
    modal.style.display = "none"; // Hide the modal
});

// Confirm deletion and perform the action
confirmButton.addEventListener("click", function() {
    window.location.href = "journals.php?delete=" + deleteIndex; // Redirect to delete the journal
});

// Close modal when clicking anywhere outside the modal
window.addEventListener("click", function(event) {
    if (event.target == modal) {
        modal.style.display = "none"; // Hide the modal if clicked outside
    }
});
