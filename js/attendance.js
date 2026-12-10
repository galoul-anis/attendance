// Nazim Fridjat
$(document).ready(function () {

    // save the attendance when a checkbox changes
    $("#attendanceTable input[type=checkbox]").on("change", function () {
        var row = $(this).closest("tr");
        var studentId = row.data("id");
        var present = row.find(".present").is(":checked") ? 1 : 0;
        var participated = row.find(".participated").is(":checked") ? 1 : 0;

        $.post("save_attendance.php", {
            student_id: studentId,
            session_number: $("#attendanceTable").data("session"),
            present: present,
            participated: participated
        }, function (response) {
            $("#saveMessage").text(response);
        });
    });

});
