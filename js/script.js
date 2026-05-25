$(document).ready(function () {

    // Login form validation
    $("#loginForm").submit(function (event) {

        let email = $("#email").val();
        let password = $("#password").val();
        let role = $("#role").val();

        if (email == "" || password == "" || role == "") {
            event.preventDefault();
            $("#message").show();
        } else {
            $("#message").hide();
        }

    });


    // Load courses from database for student page
    $.ajax({
        url: "php/get_courses.php",
        method: "GET",
        success: function (courses) {

            let rows = "";

            for (let i = 0; i < courses.length; i++) {

                let actionButton = "";

                if (courses[i].remaining_seats <= 0) {
                    actionButton = "<button class='btn btn-secondary btn-sm' disabled>Full</button>";
                } else {
                    actionButton = "<button class='btn btn-success btn-sm register-btn' data-course-id='" + courses[i].id + "'>Register</button>";
                }

                rows += "<tr>" +
                    "<td>" + courses[i].course_code + "</td>" +
                    "<td>" + courses[i].course_title + "</td>" +
                    "<td>" + courses[i].description + "</td>" +
                    "<td>" + courses[i].credit_hours + "</td>" +
                    "<td>" + courses[i].capacity + "</td>" +
                    "<td>" + courses[i].registered_students + "</td>" +
                    "<td>" + courses[i].remaining_seats + "</td>" +
                    "<td>" + actionButton + "</td>" +
                    "</tr>";
            }

            $("#coursesBody").html(rows);
        }
    });


    // Load my registered courses from database
    $.ajax({
        url: "php/get_my_courses.php",
        method: "GET",
        success: function (myCourses) {

            let rows = "";

            if (myCourses.length == 0) {

                $("#myCoursesTable").hide();
                $("#emptyCoursesMessage").show();

            } else {

                for (let i = 0; i < myCourses.length; i++) {

                    rows += "<tr>" +
                        "<td>" + myCourses[i].course_code + "</td>" +
                        "<td>" + myCourses[i].course_title + "</td>" +
                        "<td>" + myCourses[i].credit_hours + "</td>" +
                        "<td>" + myCourses[i].registration_date + "</td>" +
                        "<td>" +
                        "<button class='btn btn-danger btn-sm drop-btn' data-registration-id='" + myCourses[i].registration_id + "'>Drop</button>" +
                        "</td>" +
                        "</tr>";
                }

                $("#myCoursesBody").html(rows);
            }

        }
    });


    // Load courses in admin manage courses page
    function loadAdminCourses() {

        $.ajax({
            url: "php/admin_get_courses.php",
            method: "GET",
            success: function (courses) {

                let rows = "";

                for (let i = 0; i < courses.length; i++) {

                    rows += "<tr>" +
                        "<td>" + courses[i].course_code + "</td>" +
                        "<td>" + courses[i].course_title + "</td>" +
                        "<td>" + courses[i].description + "</td>" +
                        "<td>" + courses[i].credit_hours + "</td>" +
                        "<td>" + courses[i].capacity + "</td>" +
                        "<td>" + courses[i].registered_students + "</td>" +
                        "<td>" +
                        "<button class='btn btn-warning btn-sm edit-course-btn' " +
                        "data-course-id='" + courses[i].id + "' " +
                        "data-course-code='" + courses[i].course_code + "' " +
                        "data-course-title='" + courses[i].course_title + "' " +
                        "data-description='" + courses[i].description + "' " +
                        "data-credit-hours='" + courses[i].credit_hours + "' " +
                        "data-capacity='" + courses[i].capacity + "' " +
                        "data-registered='" + courses[i].registered_students + "'>Edit</button> " +
                        "<button class='btn btn-danger btn-sm delete-course-btn' data-course-id='" + courses[i].id + "'>Delete</button>" +
                        "</td>" +
                        "</tr>";
                }

                $("#adminCoursesBody").html(rows);
            }
        });

    }

    loadAdminCourses();


    // Load courses into prerequisite dropdowns
    $.ajax({
        url: "php/admin_get_courses.php",
        method: "GET",
        success: function (courses) {

            let options = "<option value=''>Select course</option>";

            for (let i = 0; i < courses.length; i++) {

                options += "<option value='" + courses[i].id + "'>" +
                    courses[i].course_code + " - " + courses[i].course_title +
                    "</option>";
            }

            $("#courseName").html(options);
            $("#prerequisiteName").html(options);
        }
    });


    // Load prerequisite rules from database
    function loadPrerequisites() {

        $.ajax({
            url: "php/admin_get_prerequisites.php",
            method: "GET",
            success: function (rules) {

                let rows = "";

                for (let i = 0; i < rules.length; i++) {

                    rows += "<tr>" +
                        "<td>" + rules[i].course_code + " - " + rules[i].course_title + "</td>" +
                        "<td>" + rules[i].prerequisite_code + " - " + rules[i].prerequisite_title + "</td>" +
                        "<td>" +
                        "<button class='btn btn-danger btn-sm delete-prerequisite-btn' data-rule-id='" + rules[i].id + "'>Delete</button>" +
                        "</td>" +
                        "</tr>";
                }

                $("#prerequisitesBody").html(rows);
            }
        });

    }

    loadPrerequisites();


    // Course search by course code or title only
    $("#courseSearch").on("keyup", function () {

        let searchValue = $("#courseSearch").val().toLowerCase();

        $("#coursesTable tbody tr").each(function () {

            let courseCode = $(this).find("td:eq(0)").text().toLowerCase();
            let courseTitle = $(this).find("td:eq(1)").text().toLowerCase();

            if (courseCode.indexOf(searchValue) > -1 || courseTitle.indexOf(searchValue) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }

        });

    });


    // Register course using PHP
    $(document).on("click", ".register-btn", function () {

        let button = $(this);
        let courseId = button.data("course-id");

        $.ajax({
            url: "php/register_course.php",
            method: "POST",
            data: {
                course_id: courseId
            },
            success: function (response) {

                if (response.status == "success") {

                    $("#courseMessage").text(response.message);
                    $("#courseMessage").removeClass("alert-danger");
                    $("#courseMessage").addClass("alert-success");
                    $("#courseMessage").show();

                    button.text("Registered");
                    button.removeClass("btn-success");
                    button.addClass("btn-secondary");
                    button.prop("disabled", true);

                } else {

                    $("#courseMessage").text(response.message);
                    $("#courseMessage").removeClass("alert-success");
                    $("#courseMessage").addClass("alert-danger");
                    $("#courseMessage").show();

                }

            }
        });

    });


    // Drop course using PHP
    $(document).on("click", ".drop-btn", function () {

        let answer = confirm("Are you sure you want to drop this course?");

        if (answer == true) {

            let button = $(this);
            let registrationId = button.data("registration-id");

            $.ajax({
                url: "php/drop_course.php",
                method: "POST",
                data: {
                    registration_id: registrationId
                },
                success: function (response) {

                    if (response.status == "success") {

                        button.closest("tr").remove();

                        $("#dropMessage").text(response.message);
                        $("#dropMessage").removeClass("alert-danger");
                        $("#dropMessage").addClass("alert-warning");
                        $("#dropMessage").show();

                        let remainingRows = $("#myCoursesTable tbody tr").length;

                        if (remainingRows == 0) {
                            $("#myCoursesTable").hide();
                            $("#emptyCoursesMessage").show();
                        }

                    } else {

                        $("#dropMessage").text(response.message);
                        $("#dropMessage").removeClass("alert-warning");
                        $("#dropMessage").addClass("alert-danger");
                        $("#dropMessage").show();

                    }

                }
            });

        }

    });


    // Save course: add new or update existing
    $("#addCourseForm").submit(function (event) {

        event.preventDefault();

        let courseId = $("#courseId").val();
        let courseCode = $("#newCourseCode").val();
        let courseTitle = $("#newCourseTitle").val();
        let creditHours = $("#newCreditHours").val();
        let capacity = $("#newCapacity").val();
        let registeredStudents = $("#newRegistered").val();
        let description = $("#newDescription").val();

        if (registeredStudents == "") {
            registeredStudents = 0;
        }

        let phpFile = "php/admin_add_course.php";

        if (courseId != "") {
            phpFile = "php/admin_update_course.php";
        }

        $.ajax({
            url: phpFile,
            method: "POST",
            data: {
                course_id: courseId,
                course_code: courseCode,
                course_title: courseTitle,
                description: description,
                credit_hours: creditHours,
                capacity: capacity,
                registered_students: registeredStudents
            },
            success: function (response) {

                if (response.status == "success") {

                    $("#adminCourseMessage").text(response.message);
                    $("#adminCourseMessage").removeClass("alert-danger");
                    $("#adminCourseMessage").addClass("alert-success");
                    $("#adminCourseMessage").show();

                    $("#addCourseForm")[0].reset();
                    $("#courseId").val("");

                    loadAdminCourses();

                } else {

                    $("#adminCourseMessage").text(response.message);
                    $("#adminCourseMessage").removeClass("alert-success");
                    $("#adminCourseMessage").addClass("alert-danger");
                    $("#adminCourseMessage").show();

                }

            }
        });

    });


    // Move course data to form for editing
    $(document).on("click", ".edit-course-btn", function () {

        $("#courseId").val($(this).data("course-id"));
        $("#newCourseCode").val($(this).data("course-code"));
        $("#newCourseTitle").val($(this).data("course-title"));
        $("#newDescription").val($(this).data("description"));
        $("#newCreditHours").val($(this).data("credit-hours"));
        $("#newCapacity").val($(this).data("capacity"));
        $("#newRegistered").val($(this).data("registered"));

        $("#adminCourseMessage").text("Course information loaded. Edit the form and click Save Course.");
        $("#adminCourseMessage").removeClass("alert-danger");
        $("#adminCourseMessage").addClass("alert-success");
        $("#adminCourseMessage").show();

    });


    // Clear course form
    $("#clearCourseForm").click(function () {
        $("#courseId").val("");
    });


    // Delete course from database
    $(document).on("click", ".delete-course-btn", function () {

        let answer = confirm("Are you sure you want to delete this course?");

        if (answer == true) {

            let courseId = $(this).data("course-id");

            $.ajax({
                url: "php/admin_delete_course.php",
                method: "POST",
                data: {
                    course_id: courseId
                },
                success: function (response) {

                    if (response.status == "success") {

                        $("#adminCourseMessage").text(response.message);
                        $("#adminCourseMessage").removeClass("alert-danger");
                        $("#adminCourseMessage").addClass("alert-success");
                        $("#adminCourseMessage").show();

                        loadAdminCourses();

                    } else {

                        $("#adminCourseMessage").text(response.message);
                        $("#adminCourseMessage").removeClass("alert-success");
                        $("#adminCourseMessage").addClass("alert-danger");
                        $("#adminCourseMessage").show();

                    }

                }
            });

        }

    });


    // Add prerequisite rule to database
    $("#addPrerequisiteForm").submit(function (event) {

        event.preventDefault();

        let courseId = $("#courseName").val();
        let prerequisiteId = $("#prerequisiteName").val();

        $.ajax({
            url: "php/admin_add_prerequisite.php",
            method: "POST",
            data: {
                course_id: courseId,
                prerequisite_course_id: prerequisiteId
            },
            success: function (response) {

                if (response.status == "success") {

                    $("#prerequisiteMessage").text(response.message);
                    $("#prerequisiteMessage").removeClass("alert-danger");
                    $("#prerequisiteMessage").addClass("alert-success");
                    $("#prerequisiteMessage").show();

                    $("#addPrerequisiteForm")[0].reset();

                    loadPrerequisites();

                } else {

                    $("#prerequisiteMessage").text(response.message);
                    $("#prerequisiteMessage").removeClass("alert-success");
                    $("#prerequisiteMessage").addClass("alert-danger");
                    $("#prerequisiteMessage").show();

                }

            }
        });

    });


    // Delete prerequisite rule from database
    $(document).on("click", ".delete-prerequisite-btn", function () {

        let answer = confirm("Are you sure you want to delete this prerequisite rule?");

        if (answer == true) {

            let ruleId = $(this).data("rule-id");

            $.ajax({
                url: "php/admin_delete_prerequisite.php",
                method: "POST",
                data: {
                    rule_id: ruleId
                },
                success: function (response) {

                    if (response.status == "success") {

                        $("#prerequisiteMessage").text(response.message);
                        $("#prerequisiteMessage").removeClass("alert-danger");
                        $("#prerequisiteMessage").addClass("alert-success");
                        $("#prerequisiteMessage").show();

                        loadPrerequisites();

                    } else {

                        $("#prerequisiteMessage").text(response.message);
                        $("#prerequisiteMessage").removeClass("alert-success");
                        $("#prerequisiteMessage").addClass("alert-danger");
                        $("#prerequisiteMessage").show();

                    }

                }
            });

        }

    });

});
