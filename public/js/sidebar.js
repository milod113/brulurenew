function toggleDropdown(event) {
    event.preventDefault();
    const dropdownMenu = event.target.nextElementSibling;

    // Toggle the display of the dropdown menu
    if (dropdownMenu.style.display === "block") {
        dropdownMenu.style.display = "none";
    } else {
        dropdownMenu.style.display = "block";
    }

    // Close other dropdowns
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(menu => {
        if (menu !== dropdownMenu) {
            menu.style.display = "none";
        }
    });
}

// Close dropdowns when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.nav-link')) {
        const dropdowns = document.querySelectorAll('.dropdown-menu');
        dropdowns.forEach(menu => {
            menu.style.display = "none";
        });
    }
}
