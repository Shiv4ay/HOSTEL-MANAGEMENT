// document.addEventListener("DOMContentLoaded", function () {
//   const form = document.querySelector("form");

//   form.addEventListener("submit", function (event) {
//     event.preventDefault(); 


//     const username = document.querySelector(".input-box input[type='text']").value;
//     const password = document.querySelector(".input-box input[type='password']").value;


//     if (username === "student" && password === "1234") {
//       window.location.href = "dashboard.html";
//     } else {
//       alert("Invalid username or password!");
//     }
//   });
// });



    // document.getElementById("loginForm").addEventListener("submit", function (e) {
    //   e.preventDefault();

    //   const userInput = document.getElementById("userInput").value.trim();
    //   const password = document.getElementById("password").value;

      
    //   if (userInput === "" || password === "") {
    //     alert(" Please fill in all fields.");
    //     return;
    //   }

    //   if (userInput.includes("@")) {
    //     alert("Logging in with Email: " + userInput);
    //   } else {
        
    //     alert("Logging in with Username: " + userInput);
    //   }


    //   window.location.href = "dashboard.html";
    // });



  // document.getElementById("loginForm").addEventListener("submit", function (e) {
  //     e.preventDefault();
  //     const loginInput = document.getElementById("loginInput").value;
  //     const loginPassword = document.getElementById("loginPassword").value;

  //     const user = JSON.parse(localStorage.getItem("user"));

  //     if (user &&
  //        (user.username === loginInput || user.email === loginInput) &&
  //        user.password === loginPassword) {
  //       alert(" Login successful!");
  //       window.location.href = "dashboard.html";
  //     } else {
  //       alert(" Invalid credentials. Try again!");
  //     }
  //   });