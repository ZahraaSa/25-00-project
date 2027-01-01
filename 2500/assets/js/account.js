const deleteForm = document.getElementById("deleteAccountForm");

if (deleteForm) {
    deleteForm.addEventListener("submit", function(event) {
        const answer = confirm(
            "Are you sure you want to permanently delete your account?"
        );

        if (!answer) {
            event.preventDefault();
        }
    });
}
