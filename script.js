        function copyText(button) {
            const textElement = button.nextElementSibling;
            const text = textElement.innerText;


            navigator.clipboard.writeText(text).then(() => {
                button.innerText = "✅ Copied!";
                button.classList.add("copied");

                // highlight effect add
                textElement.classList.add("highlight");
                setTimeout(() => {
                    button.innerText = "Copy";
                    button.classList.remove("copied");
                    textElement.classList.remove("highlight"); // remove highlight
                }, 2000);
            });
        }


        // ----------------------------------------------------------------------------------------------------------------------------------------
        // Disable right-click


        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
        });

        // Disable F12, Ctrl+Shift+I, Ctrl+U
        document.addEventListener("keydown", function(e) {
            // F12
            if (e.keyCode == 123) {
                e.preventDefault();
            }
            // Ctrl+Shift+I
            if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
                e.preventDefault();
            }
            // Ctrl+U
            if (e.ctrlKey && e.keyCode == 85) {
                e.preventDefault();
            }
        });

        // Search functionality
        document.getElementById("searchBar").addEventListener("keyup", function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll(".prompt-item");

            items.forEach(function(item) {
                let text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = "";
                } else {
                    item.style.display = "none";
                }
            });
        });
        // --------------------------------------------------------------------------------------------------------------------------------------------
