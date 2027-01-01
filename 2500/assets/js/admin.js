const deleteHallForms = document.querySelectorAll(".delete-hall-form");

deleteHallForms.forEach(function(form) {
    form.addEventListener("submit", function(event) {
        const answer = window.confirm("Delete this hall?");

        if (!answer) {
            event.preventDefault();
        }
    });
});
