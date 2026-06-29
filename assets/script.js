$(document).ready(function () {

  // Phone field - sirf digits allow karo (dono forms ke liye kaam karega)
  $('#phonenumber').on('keypress', function (e) {
    let charCode = e.which ? e.which : e.keyCode;
    if (charCode >= 48 && charCode <= 57) {
      return true;
    }
    return false;
  });

  // ---------- Patient Register Form ----------
  $('#signupForm').validate({
    rules: {
      name: { required: true, minlength: 5 },
      email: { required: true, email: true },
      phone: { required: true, minlength: 11, maxlength: 11 },
      username: { required: true, minlength: 3 },
      password: { required: true, minlength: 6 },
      address: { required: true }
    },
    messages: {
      name: { required: "Username is required", minlength: "At least 5 letters are required" },
      email: { required: "Email is required", email: "Please enter a valid email" },
      phone: {
        required: "Phone number is required",
        minlength: "Phone number must be 11 digits",
        maxlength: "Phone number must be 11 digits"
      },
      username: { required: "Username is required", minlength: "At least 3 characters required" },
      password: { required: "Password is required", minlength: "At least 6 characters required" },
      address: { required: "Address is required" }
    }
  });

  // ---------- Doctor Register Form ----------
  $('#doctorRegisterForm').validate({
    rules: {
      username: { required: true, minlength: 3 },
      password: { required: true, minlength: 6 },
      name: { required: true, minlength: 5 },
      phone: { required: true, minlength: 11, maxlength: 11 },
      email: { required: true, email: true },
      address: { required: true },
      speciality_id: { required: true },
      city_id: { required: true },
      certificate: { required: true }
    },
    messages: {
      username: { required: "Username is required", minlength: "At least 3 characters required" },
      password: { required: "Password is required", minlength: "At least 6 characters required" },
      name: { required: "Full name is required", minlength: "At least 5 letters are required" },
      phone: {
        required: "Phone number is required",
        minlength: "Phone number must be 11 digits",
        maxlength: "Phone number must be 11 digits"
      },
      email: { required: "Email is required", email: "Please enter a valid email" },
      address: { required: "Address is required" },
      speciality_id: { required: "Please select a speciality" },
      city_id: { required: "Please select a city" },
      certificate: { required: "Please upload your certificate" }
    }
  });

  // ---------- Login Form ----------
  $('#loginForm').validate({
    rules: {
      username: { required: true },
      password: { required: true }
    },
    messages: {
      username: { required: "Username is required" },
      password: { required: "Password is required" }
    }
  });

});