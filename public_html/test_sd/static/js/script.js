function show_password() {
  var field = document.getElementById("passwordField");
  if (field && field.type === "password") {
    field.type = "text";
  } else if (field) {
    field.type = "password";
  }
}
function clear(event) {
  var days = document.getElementsByClassName("day");
  for (var i = 0; i < days.length; i++) {
    if (days[i].type == "radio") {
      days[i].checked = false;
    }
  }

  // Prevent the default form submission
  event.preventDefault();
}