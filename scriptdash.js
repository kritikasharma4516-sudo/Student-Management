 function togglesidebar() {
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("main");
        const toggleBtn = document.querySelector(".toggle-btn");
        sidebar.classList.toggle("hidden");
        mainContent.classList.toggle("full");
        toggleBtn.classList.toggle("active");
    }
    window.addEventListener('scroll', function () {
        const nav = document.querySelector('nav');
        if (window.scrollY > 10) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
 function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
  }
    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }

