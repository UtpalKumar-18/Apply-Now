$(document).ready(function () {
  // Set today's date as the latest allowed date of birth.
  const today = new Date().toISOString().split("T")[0];
  $("#dob").attr("max", today);

  // Update the character count for the optional reason field.
  $("#reason").on("input", function () {
    $("#charCount").text($(this).val().length + " / 400");
  });

  // Clear the field's error message when the user changes its value.
  $("#applicationForm input, #applicationForm select, #applicationForm textarea").on("input change", function () {
    $(this).closest(".field").find(".error").text("");
    if (this.id === "declaration") $("#declarationError").text("");
  });

  $("#applicationForm").on("submit", function (event) {
    let valid = true;
    $(".error").text("");

    const name = $("#full_name").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const dob = $("#dob").val();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phonePattern = /^[0-9]{10}$/;

    if (name.length < 2) {
      $("#nameError").text("Enter your name (at least 2 characters).");
      valid = false;
    }
    if (!emailPattern.test(email)) {
      $("#emailError").text("Enter a valid email address.");
      valid = false;
    }
    if (!phonePattern.test(phone)) {
      $("#phoneError").text("Enter a valid 10-digit mobile number.");
      valid = false;
    }
    if (!dob || dob > today) {
      $("#dobError").text("Select a valid date of birth.");
      valid = false;
    }

    const requiredFields = [
      ["gender", "genderError"],
      ["application_type", "typeError"],
      ["applying_for", "applyError"],
      ["qualification", "qualificationError"],
      ["address", "addressError"]
    ];

    requiredFields.forEach(function (item) {
      if (!$("#" + item[0]).val().trim()) {
        $("#" + item[1]).text("This field is required.");
        valid = false;
      }
    });

    if (!$("#declaration").is(":checked")) {
      $("#declarationError").text("Please accept the declaration.");
      valid = false;
    }

    // Stop submission if any field is invalid.
    if (!valid) {
      event.preventDefault();
      const firstError = $(".error").filter(function () {
        return $(this).text() !== "";
      }).first();
      if (firstError.length) {
        $("html, body").animate({ scrollTop: firstError.offset().top - 120 }, 300);
      }
    }
    // If valid, the form is sent to process.php.
  });

  // Reset custom error messages when the reset button is clicked.
  $("#applicationForm").on("reset", function () {
    setTimeout(function () {
      $(".error").text("");
      $("#charCount").text("0 / 400");
    }, 0);
  });
});
