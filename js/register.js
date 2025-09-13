document.getElementById("registerForm").addEventListener("submit", function (e) {
      e.preventDefault(); // prevent real form submission

      const username = document.getElementById("username").value.trim();
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();

      if (username && email && password) {
        alert(" Registered successfully! Redirecting to login...");
        window.location.href = "login.html";
      } else {
        alert(" Please fill in all the fields.");
      }
    });