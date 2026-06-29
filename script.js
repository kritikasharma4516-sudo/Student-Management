function showForm(formId) {
    document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
    document.getElementById(formId).classList.add('active');
    event.target.classList.add('active');
}
 function data() {
    var a = document.getElementById("f3").value;
    var b = document.getElementById("f1").value;
    var c = document.getElementById("f2").value;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (a == "" || b == "" || c == "") {
        alert("Please enter all values");
        return false;
    }
    else if (!emailPattern.test(b)) {
        alert("Invalid email address");
        return false;
    }
       else {
        return true;
    }
}
function accept() {
    var z = document.getElementById("g1").value;
    var y = document.getElementById("g2").value;
    var x = document.getElementById("g3").value;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var w = document.getElementById("g4").value;
    var v = document.getElementById("g5").value;
    var u = document.getElementById("g6").value;
    var today = new Date();
    var dob = new Date(w);
    if (z == "" || y == "" || x == "" || w == "" ) {
        alert("Please enter all values");
        return false;
    }
    else if (!emailPattern.test(y)) {
        alert("Invalid email address");
        return false;
    }
    else if (x.length !== 10) {
        alert("Number must be exactly 10 digits");
        return false;
    }
    else if (isNaN(x)) {
        alert("Only numbers are allowed in phone number");
        return false;
    }
    else if (dob > today) {
        alert("Date cannot be in future");
        return false;
    }
    else if (v === "") {
        alert("Please select a course");
        return false;
    } else if (u === "") {
        alert("Please select a semester");
        return false;
    }

    else {
        return true;
    }

}
    const showHidePass = document.getElementById('showHidePassword');
    const userPassword = document.getElementById('f2');

    showHidePass.addEventListener('click', function () {
        const type = userPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        userPassword.setAttribute('type', type);

        // Toggle icon classes
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
