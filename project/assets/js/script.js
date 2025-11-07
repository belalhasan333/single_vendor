// Wait until the DOM is fully loaded
document.addEventListener("DOMContentLoaded", function() {

    // Example: Show alert when "Add to Cart" button is clicked
    const cartButtons = document.querySelectorAll(".btn-primary");
    cartButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            // Prevent default if needed (optional)
            // event.preventDefault();

            alert("Product added to cart!");
        });
    });

    // Example: Simple form validation for checkout (order.php)
    const checkoutForm = document.querySelector("form");
    if(checkoutForm){
        checkoutForm.addEventListener("submit", function(event){
            const phoneField = checkoutForm.querySelector("input[name='phone']");
            if(phoneField && !/^\d{10,15}$/.test(phoneField.value)){
                alert("Please enter a valid phone number (10-15 digits).");
                event.preventDefault(); // Stop form submission
            }
        });
    }

    // Example: Toggle mobile menu (if you have a nav toggle button)
    const menuToggle = document.querySelector("#menu-toggle");
    const navMenu = document.querySelector("#nav-menu");
    if(menuToggle && navMenu){
        menuToggle.addEventListener("click", function(){
            navMenu.classList.toggle("active");
        });
    }

});