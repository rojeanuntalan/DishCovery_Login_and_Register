function validateRegister() {
    let password = document.getElementById("password").value;
    if (password.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }
    return true;
}

function validateLogin() {
    return true;
}

// Toggle password visibility
function togglePasswordVisibility(input, btn) {
    if (input.type === "password") {
        input.type = "text";
        btn.textContent = "Hide";
    } else {
        input.type = "password";
        btn.textContent = "Show";
    }
}

// Initialize password toggles on page load
document.addEventListener('DOMContentLoaded', function() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
        let wrapper = input.parentElement;
        if (!wrapper.classList.contains('password-input-wrapper')) {
            const newWrapper = document.createElement('div');
            newWrapper.className = 'password-input-wrapper';
            input.parentNode.insertBefore(newWrapper, input);
            newWrapper.appendChild(input);
            wrapper = newWrapper;
        }

        // ensure input has an id
        if (!input.id) {
            input.id = 'pwd-' + Math.random().toString(36).slice(2, 9);
        }

        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'toggle-password';
        toggleBtn.textContent = 'Show';
        toggleBtn.onclick = function(e) {
            e.preventDefault();
            togglePasswordVisibility(input, toggleBtn);
        };
        wrapper.appendChild(toggleBtn);
    });
});
