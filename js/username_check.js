// Implemented by: [NEHAR Rihab]

$(document).ready(function () {

    var timer = null;          // delay timer (about 400 ms)
    var requestId = 0;         // ignore old answers if the user keeps typing
    var usernameTaken = false; // true while the username is already used

    function showMessage(text, color) {
        $("#username-msg").text(text).css("color", color);
    }

    function checkUsername() {
        var username = $.trim($("#username").val());

        if (username === "") {
            usernameTaken = false;
            $("#username-msg").text("");
            return;
        }

        requestId++;
        var thisRequest = requestId;

        $.ajax({
            url: "check_username.php",
            type: "GET",
            data: { username: username },
            dataType: "json",
            success: function (response) {
                if (thisRequest !== requestId) {
                    return; // an newer request exists, ignore this answer
                }
                if (response.available) {
                    usernameTaken = false;
                    showMessage(response.message, "green");
                } else {
                    usernameTaken = true;
                    showMessage(response.message, "red");
                }
            },
            error: function () {
                if (thisRequest !== requestId) {
                    return;
                }
                usernameTaken = false; // signup.php still checks on the server
                showMessage("Could not check the username. Please try again.", "red");
            }
        });
    }

    // While typing: wait 400 ms after the last key before calling the server
    $("#username").on("keyup", function () {
        clearTimeout(timer);
        timer = setTimeout(checkUsername, 400);
    });

    // When leaving the field: check immediately
    $("#username").on("blur", function () {
        clearTimeout(timer);
        checkUsername();
    });

    // Block the submit while the username is used
    $("#signup-form").on("submit", function (e) {
        if (usernameTaken) {
            e.preventDefault();
            showMessage("This username is already used. Choose another one.", "red");
            $("#username").focus();
        }
    });
});
