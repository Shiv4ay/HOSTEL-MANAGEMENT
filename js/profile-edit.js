document.addEventListener("DOMContentLoaded", function () {
  const editBtn = document.getElementById("edit-btn");
  const saveBtn = document.getElementById("save-btn");
  const cancelBtn = document.getElementById("cancel-btn");

  const fields = ["name", "email", "phone"]; 

  editBtn.addEventListener("click", () => {
    fields.forEach(f => {
      document.getElementById(f + "-text").style.display = "none";
      document.getElementById(f + "-input").style.display = "inline-block";
    });
    editBtn.style.display = "none";
    saveBtn.style.display = "inline-block";
    cancelBtn.style.display = "inline-block";
  });

  cancelBtn.addEventListener("click", () => {
    fields.forEach(f => {
      document.getElementById(f + "-input").style.display = "none";
      document.getElementById(f + "-text").style.display = "inline-block";
    });
    editBtn.style.display = "inline-block";
    saveBtn.style.display = "none";
    cancelBtn.style.display = "none";
  });

  saveBtn.addEventListener("click", () => {
    alert("Save clicked! You can now connect to backend.");
    cancelBtn.click(); 
  });
});
