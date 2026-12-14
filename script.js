document.addEventListener("DOMContentloaded", function() {
    console.log("javascript loaded successfully!");
    const submitbuttons = document.querySelectorAll("button[type='submit']");
    submitbuttons.forEach(button =>{
        button.addEventListener("click", function(e) {
            if (this.innerText.includes("save") || this.name === "submit_attendance" ) {
                const confirmsave = confirm("Are you sure you want to save today's attendance?");
                if (!confirmsave){
                    e.preventDefault();
                }
            }
        });
    });
});