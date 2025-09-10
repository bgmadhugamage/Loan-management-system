document.addEventListener("DOMContentLoaded", () => {
  
  // Form submit confirmation
  const form = document.querySelector("form");
  form.addEventListener("submit", function(e) {
    const confirmSubmit = confirm("Are you sure you want to submit the application?");
    if (!confirmSubmit) {
      e.preventDefault();
    }
  });
})