function changeView() {
    var signUpBox = document.getElementById("SignUpBox");
    var signInBox = document.getElementById("signInBox");

    signUpBox.classList.toggle("d-none");
    signInBox.classList.toggle("d-none");

}
const ctx = document.getElementById('progressChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Incorrect', 'Correct'],
        datasets: [{
            data: [51, 49],
            backgroundColor: ['#d63384', '#20c997'],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '75%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function (context) {
                        return `${context.label}: ${context.parsed}%`;
                    }
                }
            }
        }
    }
});

function mobileValidate(mobile) {
    var MobileRegex = /^(?:0|94|\+94)?7(0|1|2|4|5|6|7|8)\d{7}$/;
    return MobileRegex.test(mobile);
}

function NicValidate(nic) {
    var nicRegex = /^(([5,6,7,8,9]{1})([0-9]{1})([0,1,2,3,5,6,7,8]{1})([0-9]{6})([v|V|x|X]))|(([1,2]{1})([0,9]{1})([0-9]{2})([0,1,2,3,5,6,7,8]{1})([0-9]{7}))/;
    return nicRegex.test(nic);
}

function validateEmail(email) {
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function signUp() {
    var Year = document.getElementById("year").value;
    var UserName = document.getElementById("userName").value;
    var fName = document.getElementById("fname").value;
    var lName = document.getElementById("lname").value;
    var password = document.getElementById("password").value;
    var cpassword = document.getElementById("cpassword").value;
    var mobile = document.getElementById("mobile").value;
    var email = document.getElementById("email").value;
    var gender = document.getElementById("gender").value;
    var nic = document.getElementById("nic").value;
    document.getElementById("msgdiv").className = "d-block";

    if (Year == 0) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ A/L Year  Required! ❌";
    } else if (!UserName || !fName || !lName) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ UserName,First Name Or Last Name is Empty! ❌";
    } else if (password.length < 4 || password.length > 10 || cpassword.length < 4 || cpassword.length > 10) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ Password And Conform Password must be between 4 and 10 characters! ❌";
    } else if (!mobile || !mobileValidate(mobile)) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ Invalid Mobile Number! ❌";
    } else if (!email || !validateEmail(email)) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ Email Formate is Wrong! ❌";
    } else if (password != cpassword) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ Passwords Are Not Match! ❌";
    } else if (!nic || !NicValidate(nic)) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ NIC Number is Invalid! ❌";
    } else if (gender == 0) {
        document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg").innerHTML = "❌ Gender Required! ❌";
    } else {
        document.getElementById("msgdiv").className = "d-none";

        var form = new FormData();
        form.append("y", Year);
        form.append("U", UserName);
        form.append("F", fName);
        form.append("l", lName);
        form.append("p", password);
        form.append("cp", cpassword);
        form.append("e", email);
        form.append("m", mobile);
        form.append("g", gender);
        form.append("n", nic);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                if (response == "sucess") {
                    document.getElementById("msg").innerHTML = "✅ User Register Sucessfully ✅";
                    document.getElementById("msg").className = "alert alert-success text-center";
                    document.getElementById("msgdiv").className = "d-block";
                    document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
                    setTimeout(function () {
                        changeView();
                    }, 2000);

                } else {
                    document.getElementById("msg").innerHTML = response;
                    document.getElementById("msgdiv").className = "d-block";
                    document.getElementById("msg").scrollIntoView({ behavior: "smooth" });
                }

            }
        }

        request.open("POST", "SignUpProcess.php", true);
        request.send(form);

    }
}

function signIn() {
    var email = document.getElementById("UserName2").value;
    var password = document.getElementById("password2").value;
    var rememberme = document.getElementById("rememberMe");
    document.getElementById("msgdiv2").className = "d-block";

    if (!email || !password) {
        document.getElementById("msg2").scrollIntoView({ behavior: "smooth" });
        document.getElementById("msg2").innerHTML = "❌ Password And UserName Are Required! ❌";
    } else {
        document.getElementById("msgdiv2").className = "d-none";

        var form = new FormData();
        form.append("e", email);
        form.append("p", password);
        form.append("r", rememberme.checked);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                if (response == "success") {
                    document.getElementById("msg2").innerHTML = "✅ User Login Sucessfully ✅";
                    document.getElementById("msg2").className = "alert alert-success text-center";
                    document.getElementById("msgdiv2").className = "d-block";
                    document.getElementById("msg2").scrollIntoView({ behavior: "smooth" });
                    setTimeout(function () {
                        window.location = "home.php";
                    }, 2000);

                } else {
                    document.getElementById("msg2").innerHTML = response;
                    document.getElementById("msgdiv2").className = "d-block";
                    document.getElementById("msg2").scrollIntoView({ behavior: "smooth" });
                }
            }
        }
        request.open("POST", "SignInProcess.php", true);
        request.send(form);
    }

}

function showPassword() {
    var textfield = document.getElementById("password2");
    var button = document.getElementById("btn1");

    if (textfield.type == "password") {
        textfield.type = "text";
        button.className = "bi bi-eye-slash-fill";
    } else {
        textfield.type = "password"
        button.className = "bi bi-eye-fill";
    }

}

function signOut() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "Sucess") {
                document.getElementById("editmsg").innerHTML = "📤📤 Sign Out SucessFully 📤📤";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

            }
        }
    }

    request.open("POST", "signOutProcess.php", true);
    request.send();
}

var Fogetmodal;

function foget_password_Model() {
    Fogetmodal = document.getElementById("forgotPasswordModal");
    forgotpasswordModal = new bootstrap.Modal(Fogetmodal);
    forgotpasswordModal.show();
}

function forgotPassword() {
    var email = document.getElementById("forgot-email").value;
    var msg = document.getElementById("forgot-message");
    msg.classList.remove("d-none");
    var sendbtn = document.getElementById("forgot-password-send-code-btn");

    if (!email || !validateEmail(email)) {
        msg.className = "alert alert-danger";
        msg.innerHTML = "Invalid email";
    } else {
        var form = new FormData();
        form.append("email", email);

        msg.className = "text-primary small rounded mb-2 p-2";
        msg.innerHTML = "Sending....<span class='d-inline-block spinner-border spinner-border-sm align-middle'></span>";
        sendbtn.disabled = true;
        sendbtn.style.opacity = "0.6";

        var request = new XMLHttpRequest();

        request.open("POST", "forgetPasswordProcess.php", true);
        request.onload = () => {
            sendbtn.disabled = false;
            sendbtn.style.opacity = "1";
            var response = request.responseText;
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert " + (response == "success" ? "alert-success" : "alert-danger");
            msg.innerHTML = response === "success" ? "✓ Code sent to your email" : response;
            if (response === "success") setTimeout(() => {
                document.getElementById("forgot-step-1").classList.add("d-none");
                document.getElementById("forgot-step-2").classList.remove("d-none");
                document.getElementById("verify-message").classList.add("d-none");
            }, 1500);
        };

        request.onerror = () => {
            sendbtn.disabled = false;
            sendbtn.style.opacity = "1";
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert alert-danger";
            msg.innerHTML = "Network error.Please try again";
        };
        request.send(form);

    }
}

function verifyCode() {
    var code = document.getElementById("verify-code").value;
    var email = document.getElementById("forgot-email").value;
    var msg = document.getElementById("verify-message");
    var verifyBtn = document.getElementById("forgot-password-verify-code-btn");

    msg.classList.remove("d-none");

    var rejex = /^\d+$/;

    if (code.length !== 6 || !rejex.test(code)) {
        msg.className = "mb-4 p-3 rounded-lg text-sm text-red-500";
        msg.innerHTML = "Enter exactly 6 digits!";
    } else {
        msg.className = "text-primary small rounded mb-2 p-2";
        msg.innerHTML = "Verifying... <span class='d-inline-block spinner-border spinner-border-sm align-middle'></span>";
        verifyBtn.disabled = true;
        verifyBtn.style.opacity = "0.6";

        let form = new FormData();
        form.append("email", email);
        form.append("code", code);
        form.append("action", "verify");

        var request = new XMLHttpRequest();
        request.open("POST", "resetPasswordProcess.php", true);
        request.onload = () => {
            verifyBtn.disabled = false;
            verifyBtn.style.opacity = "1";
            let response = request.responseText.trim();
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert " + (response == "success" ? "alert-success" : "alert-danger");
            msg.innerHTML = response == "success" ? "✓ Code verified!" : response;
            if (response == "success") setTimeout(() => {
                document.getElementById("forgot-step-2").classList.add("d-none");
                document.getElementById("forgot-step-3").classList.remove("d-none");
                document.getElementById("reset-message").classList.add("d-none");
            }, 1500);
        };
        request.onerror = () => {
            verifyBtn.disabled = false;
            verifyBtn.style.opacity = "1";
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert alert-danger";
            msg.innerHTML = "Network error. Please try again.";
        };
        request.send(form);
    }
}

function resetPassword() {
    var pwd = document.getElementById("reset-password").value;
    var confirm = document.getElementById("reset-password-confirm").value;
    var email = document.getElementById("forgot-email").value;
    var msg = document.getElementById("reset-message");
    var resetBtn = document.getElementById("forgot-password-rset-code-btn");

    msg.classList.remove("d-none");

    if (!pwd || !confirm) {
        msg.className = "mb-4 p-3 rounded small alert alert-danger";
        msg.innerHTML = "All fields required!";
    } else if (pwd.length < 4) {
        msg.className = "mb-4 p-3 rounded small alert alert-danger";
        msg.innerHTML = "Password must be 4+ characters!";
    } else if (pwd !== confirm) {
        msg.className = "mb-4 p-3 rounded small alert alert-danger";
        msg.innerHTML = "Passwords don't match!";
    } else {
        msg.className = "text-primary small rounded mb-2 p-2";
        msg.innerHTML = "Resetting... <span class='d-inline-block spinner-border spinner-border-sm align-middle'></span>";
        resetBtn.disabled = true;
        resetBtn.style.opacity = "0.6";

        var form = new FormData();
        form.append("email", email);
        form.append("password", pwd);
        form.append("cpassword", confirm);
        form.append("action", "reset");

        var request = new XMLHttpRequest();
        request.open("POST", "resetPasswordProcess.php", true);
        request.onload = () => {
            resetBtn.disabled = false;
            resetBtn.style.opacity = "1";
            let response = request.responseText.trim();
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert " + (response == "success" ? "alert-success" : "alert-danger");
            msg.innerHTML = response == "success" ? "✓ Password reset successfully!" : response;
            if (response == "success") setTimeout(() => {
                let modalEl = document.getElementById("forgotPasswordModal");
                let forgotpasswordModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                forgotpasswordModal.hide();
                document.getElementById("reset-password").value = "";
                document.getElementById("reset-password-confirm").value = "";
            }, 2000);
        };
        request.onerror = () => {
            resetBtn.disabled = false;
            resetBtn.style.opacity = "1";
            msg.classList.remove("d-none");
            msg.className = "small rounded mb-2 p-2 alert alert-danger";
            msg.innerHTML = "Network error. Please try again.";
        };
        request.send(form);
    }
}


function backToEmail() {
    document.getElementById("forgot-step-2").classList.add("d-none");
    document.getElementById("forgot-step-1").classList.remove("d-none");
    document.getElementById("verify-code").value = "";
    document.getElementById("verify-message").classList.add("d-none");

}


function changeProfileImg() {

    var img = document.getElementById("profileimage");

    img.onchange = function () {

        var file = this.files[0];
        var url = window.URL.createObjectURL(file);

        document.getElementById("img").src = url;

    }

}

function upadateProfille() {
    var fnameEl = document.getElementById("fname");
    var lnameEl = document.getElementById("lname");
    var mobileEl = document.getElementById("mobile");
    var PnameEl = document.getElementById("Pname");
    var PmobileEl = document.getElementById("Pmobile");
    var ptypeEl = document.getElementById("ptype");
    var iimg = document.getElementById("profileimage").files[0];

    var finame = fnameEl.value;
    var liname = lnameEl.value;
    var mobile = mobileEl ? mobileEl.value : "";
    var Parname = PnameEl ? PnameEl.value : "";
    var Parmobile = PmobileEl ? PmobileEl.value : "";
    var Partype = ptypeEl ? ptypeEl.value : "";

    // Quick debug: use console.log and alert
    console.log({ finame, liname, mobile, Parname, Parmobile, Partype });



    var form = new FormData();
    form.append("F", finame);
    form.append("L", liname);
    form.append("M", mobile);
    form.append("PN", Parname);
    form.append("PM", Parmobile);
    form.append("PT", Partype);
    form.append("img", iimg);



    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "Updated" || response == "Saved") {
                document.getElementById("editmsg").innerHTML = "✅ Upadted Your Profile Sucessfull ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";

                // Scroll to the message
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

                setTimeout(function () {
                    window.location.reload();
                }, 2000);
            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editmsg").className = "alert alert-danger text-center";
                document.getElementById("editdiv").className = "d-block";

                // Scroll to the message
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }

    request.open("POST", "UpadteProfileProcess.php", true);
    request.send(form);
}



function sP() {
    var textfield = document.getElementById("sp");
    var button = document.getElementById("basic-addon2");

    if (textfield.type == "password") {
        textfield.type = "text";
        button.className = "bi bi-eye-fill text-white";

    } else {
        textfield.type = "password"
        button.className = "bi bi-eye-slash-fill text-white";
    }
}

function serchTasks() {

    var serach = document.getElementById("search1").value;

    var form = new FormData();
    form.append("s", serach);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 & request.status == 200) {
            var response = request.responseText;
            document.getElementById("serchresult").innerHTML = response;

        }
    }
    request.open("POST", "serchTaskProcess.php", true);
    request.send(form);
}

function AddYourTasks() {
    var add = document.getElementById("Text1").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editmsg").innerHTML = "✅Your Task Added Sucessfully✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);
            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editmsg").className = "alert alert-danger text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("GET", "AddTaskProcess.php?add=" + add, true);
    request.send();
}

function SearchOwnTask() {
    var search = document.getElementById("search1").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("serchresult1").innerHTML = response;
        }
    }
    request.open("GET", "serchOwnTaskProcess.php?search=" + search, true);
    request.send();
}


// Track answers per question
let answeredQuestions = {};

// Called when a radio option is clicked
function markAnswer(x) {
    let isCorrect = x.dataset.correct === "1";
    let questionId = x.name;

    // Save whether this question was answered correctly
    answeredQuestions[questionId] = isCorrect;
}


function showResult(x) {
    // Clear previous highlights
    document.querySelectorAll('.task-card .form-check').forEach(div => {
        div.classList.remove("bg-success", "bg-danger", "text-white");
    });

    const checkedRadios = document.querySelectorAll('.task-card input[type="radio"]:checked');
    let correctCount = 0;

    checkedRadios.forEach(radio => {
        if (radio.dataset.correct === "1") {
            radio.parentElement.classList.add("bg-success", "text-white");
            correctCount++;
        } else {
            radio.parentElement.classList.add("bg-danger", "text-white");

            const questionName = radio.name;
            const correctOption = document.querySelector(
                'input[name="' + questionName + '"][data-correct="1"]'
            );
            if (correctOption) {
                correctOption.parentElement.classList.add("bg-success", "text-white");
            }
        }
    });

    // Disable all radios
    document.querySelectorAll('.task-card input[type="radio"]').forEach(radio => {
        radio.disabled = true;
    });

    // Disable Done button
    const doneButton = document.getElementById("doneBtn");
    if (doneButton) {
        doneButton.disabled = true;
    }

    if (correctCount > 0) {
        document.getElementById("editmsg").innerHTML = " 🎁 You Got " + correctCount + " Correct answers! 🎁";
        document.getElementById("editmsg").className = "alert alert-success text-center";
        document.getElementById("editdiv").className = "d-block";

        // Scroll to the message
        document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
    } else {
        document.getElementById("editmsg").innerHTML = " You Got " + correctCount + " Correct answers! ";
        document.getElementById("editmsg").className = "alert alert-danger text-center";
        document.getElementById("editdiv").className = "d-block";

        // Scroll to the message
        document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
    }

    // Add Next button if not already added
    if (!document.getElementById("nextBtn")) {
        const nextButton = document.createElement("button");
        nextButton.id = "nextBtn";
        nextButton.className = "btn btn-success";
        nextButton.textContent = "Next";

        nextButton.onclick = function () {
            window.location.href = "QuestionResult.php?Cont=" + correctCount + "& Tid=" + x;
        };

        document.getElementById("buttonRow").appendChild(nextButton);
    }
}

function GoHome() {
    window.location = "tasklist.php";
}

function adminLogin() {
    var Aemail = document.getElementById("Aemail").value;
    var Apassword = document.getElementById("password2").value;
    var rememberme = document.getElementById("ArememberMe");

    var f = new FormData();
    f.append("Ae", Aemail);
    f.append("Ap", Apassword);
    f.append("r", rememberme.checked);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Admin Login Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "AdminPanel.php";
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

            }

        }
    }

    request.open("POST", "adminLoginProcess.php", true);
    request.send(f)

}

function status(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Status Changed Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

            }
        }
    }
    request.open("GET", "statusupdateprocess.php?Uid=" + x, true);
    request.send();
}

function SaveNew(x) {
    var fname = document.getElementById("fn").value;
    var lname = document.getElementById("lname").value;
    var email = document.getElementById("email").value;
    var mobile = document.getElementById("mobile").value;
    var gender = document.getElementById("gender").value;


    var f = new FormData();
    f.append("nic", x);
    f.append("fn", fname);
    f.append("ln", lname);
    f.append("e", email);
    f.append("m", mobile);
    f.append("g", gender);


    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editmsg").innerHTML = "✅ User Details Update Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "userMangemnt.php";
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

            }
        }
    }
    request.open("POST", "editUserdetails.php", true);
    request.send(f);

}

function printUserMangeResult() {
    var restorpage = document.body.innerHTML;
    var page = document.getElementById("viewArea").innerHTML;
    document.body.innerHTML = page;
    window.print();
    document.body.innerHTML = restorpage;
}

function EditSubject(x) {
    var subject = document.getElementById("sub").value;
    var Stream = document.getElementById("stream").value;

    var f = new FormData();
    f.append("Sub", subject);
    f.append("Stream", Stream);
    f.append("subid", x);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Subject Details Update Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "adding_Subjects.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "editsubjectProces.php", true);
    request.send(f);
}

function addsubject() {
    var subject = document.getElementById("sub").value;
    var stream = document.getElementById("stream").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Subject Details Added Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "adding_Subjects.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                 document.getElementById("editsub").className = "alert alert-danger text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }

    }
    request.open("GET", "addSubjectProcess.php?sub=" + subject + "&stream=" + stream, true);
    request.send();

}

function searchUser() {
    var serarch = document.getElementById("searchUser").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }

    }
    request.open("GET", "SearchUserProcess.php?search=" + serarch, true);
    request.send();
}

function searchSubject() {
    var serarch = document.getElementById("searchSubject").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }

    }
    request.open("GET", "SearchSubjectProcess.php?search=" + serarch, true);
    request.send();
}

function searchUnit() {
    var serarch = document.getElementById("searchunit").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }

    }
    request.open("GET", "SearchUnitProcess.php?search=" + serarch, true);
    request.send();
}

function addunit() {
    var unit = document.getElementById("unit").value;
    var subject = document.getElementById("sub").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Unit Details Added Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "manageSubUnit.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }

    }
    request.open("GET", "addunitProcess.php?sub=" + subject + "&unit=" + unit, true);
    request.send();
}

function Editunit(x) {
    var unit = document.getElementById("subU").value;
    var subject = document.getElementById("subject").value;

    var f = new FormData();
    f.append("unit", unit);
    f.append("subject", subject);
    f.append("subunitid", x);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Unit Details Update Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "manageSubUnit.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "editunitProces.php", true);
    request.send(f);
}

function Tstatus(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Status Changed Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("GET", "Tasksstatusupdateprocess.php?Uid=" + x, true);
    request.send();
}

function searchTasks() {
    var serarch = document.getElementById("searchTask").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }

    }
    request.open("GET", "SearchTasksProcess.php?search=" + serarch, true);
    request.send();
}

function SaveNewTask(x) {
    var Tname = document.getElementById("taskname").value;
    var unit = document.getElementById("unit").value;
    var year = document.getElementById("year").value;
    var DeadDate = document.getElementById("DeadDate").value;
    var DateTime = document.getElementById("DeadTime").value;


    var f = new FormData();
    f.append("Tid", x);
    f.append("Tn", Tname);
    f.append("u", unit);
    f.append("y", year);
    f.append("Dd", DeadDate);
    f.append("Dt", DateTime);


    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editmsg").innerHTML = "✅ New Task Details Added Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "OurTasks.php";
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "editTaskstails.php", true);
    request.send(f);
}

function addTasksP() {
    var Tname = document.getElementById("Tname").value;
    var unit = document.getElementById("unit").value;
    var year = document.getElementById("year").value;
    var Deaddate = document.getElementById("Dd").value;
    var Deadtime = document.getElementById("Dt").value;

    var f = new FormData();
    f.append("tn", Tname);
    f.append("u", unit);
    f.append("y", year);
    f.append("dd", Deaddate);
    f.append("dt", Deadtime);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Task Details Added Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "OurTasks.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "TaskAddingProcess.php", true);
    request.send(f);
}

function UserTaskstatus(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Status Changed Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("GET", "UIserTasksstatusupdateprocess.php?Tid=" + x, true);
    request.send();
}

function QAsearchTasks() {
    var serarch = document.getElementById("searchTask").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tbh").innerHTML = response;
        }

    }
    request.open("GET", "SearchQATasksProcess.php?search=" + serarch, true);
    request.send();
}


function addQA(x) {
    var q1 = document.getElementById("Question").value;
    var ac = document.getElementById("CAnswer").value;
    var a1 = document.getElementById("Answer1").value;
    var a2 = document.getElementById("Answer2").value;
    var a3 = document.getElementById("Answer3").value;
    var a4 = document.getElementById("Answer4").value;

    var f = new FormData();
    f.append("Tid", x);
    f.append("q1", q1);
    f.append("ac", ac);
    f.append("a1", a1);
    f.append("a2", a2);
    f.append("a3", a3);
    f.append("a4", a4);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editmsg").innerHTML = "✅ New Question And Answers Added Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "Question&AnswersList.php?Tid=" + x;
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "AddAQProcess.php", true);
    request.send(f);
}

function EditQA(x, y) {
    var q1 = document.getElementById("Question").value;
    var ac = document.getElementById("CAnswer").value;
    var a1 = document.getElementById("Answer1").value;
    var a2 = document.getElementById("Answer2").value;
    var a3 = document.getElementById("Answer3").value;
    var a4 = document.getElementById("Answer4").value;

    var f = new FormData();
    f.append("QAid", x);
    f.append("q1", q1);
    f.append("ac", ac);
    f.append("a1", a1);
    f.append("a2", a2);
    f.append("a3", a3);
    f.append("a4", a4);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Question & Answers Details Update Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "Question&AnswersList.php?Tid=" + y;
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "editQAProces.php", true);
    request.send(f);
}

function UATasksearchTasks() {
    var serarch = document.getElementById("searchTask").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tbh").innerHTML = response;
        }

    }
    request.open("GET", "SearchUATasksProcess.php?search=" + serarch, true);
    request.send();
}

function RecordYearSearch() {
    var serarch = document.getElementById("searchTask").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tbh").innerHTML = response;
        }

    }
    request.open("GET", "SearchRecordYearProcess.php?search=" + serarch, true);
    request.send();
}

function EditRecorde(x) {
    var Title = document.getElementById("tit").value;
    var RecodingURL = document.getElementById("RURL").value;
    var year = document.getElementById("year").value;
    var RecodingDate = document.getElementById("RD").value;

    var f = new FormData();
    f.append("t", Title);
    f.append("RU", RecodingURL);
    f.append("y", year);
    f.append("RD", RecodingDate);
    f.append("RID", x);


    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Recording Details Update Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "YearRecordList.php?Yid=" + year;
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "editRecodeProces.php", true);
    request.send(f);
}

function addRecoding(x) {
    var Title = document.getElementById("tit").value;
    var RecodingURL = document.getElementById("RURL").value;
    var RecodingDate = document.getElementById("RD").value;

    var f = new FormData();
    f.append("t", Title);
    f.append("RU", RecodingURL);
    f.append("y", x);
    f.append("RD", RecodingDate);



    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Recoding Details Adding Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "YearRecordList.php?Yid=" + x;
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "AddRecodingProcess.php", true);
    request.send(f);
}

function adduser() {
    var UserName = document.getElementById("un").value;
    var FirstName = document.getElementById("fn").value;
    var LastName = document.getElementById("ln").value;
    var Nic = document.getElementById("nic").value;
    var year = document.getElementById("year").value;
    var Password = document.getElementById("password").value;
    var mobile = document.getElementById("mobile").value;
    var gender = document.getElementById("gender").value;
    var email = document.getElementById("email").value;


    var f = new FormData();
    f.append("un", UserName);
    f.append("Fn", FirstName);
    f.append("Ln", LastName);
    f.append("nic", Nic);
    f.append("year", year);
    f.append("pasword", Password);
    f.append("m", mobile);
    f.append("g", gender);
    f.append("e",email);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("editsub").innerHTML = "✅ Recoding Details Adding Sucessfully ✅";
                document.getElementById("editsub").className = "alert alert-success text-center";
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location = "userMangemnt.php";
                }, 2000);

            } else {
                document.getElementById("editsub").innerHTML = response;
                document.getElementById("editsubdiv").className = "d-block";
                document.getElementById("editsub").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("POST", "AddUserProcess.php", true);
    request.send(f);
}

function Rstatus(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Status Changed Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });

            }
        }
    }
    request.open("GET", "Recodestatusupdateprocess.php?Rid=" + x, true);
    request.send();
}

function OTstatus(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ Status Changed Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("GET", "OTPstatusupdateprocess.php?OTidd=" + x, true);
    request.send();
}

function generateOTP() {
    // Generate random 6-digit number (100000–999999)
    let otp = Math.floor(100000 + Math.random() * 900000);
    document.getElementById("otpBox").textContent = otp;
    document.getElementById("copyStatus").textContent = "";

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "sucess") {
                document.getElementById("editmsg").innerHTML = "✅ OTP Update Sucessfully ✅";
                document.getElementById("editmsg").className = "alert alert-success text-center";
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
                setTimeout(function () {
                    window.location.reload();
                }, 2000);

            } else {
                document.getElementById("editmsg").innerHTML = response;
                document.getElementById("editdiv").className = "d-block";
                document.getElementById("editmsg").scrollIntoView({ behavior: "smooth" });
            }
        }
    }
    request.open("GET", "OTPCodeUpdateprocess.php?OTpcode=" + otp, true);
    request.send();

}

function copyOTP() {
    let otp = document.getElementById("otpBox").textContent;
    if (otp === "-----") {
        document.getElementById("copyStatus").textContent = "Generate an OTP first!";
        return;
    }
    navigator.clipboard.writeText(otp).then(() => {
        document.getElementById("copyStatus").textContent = "OTP copied ✔️";
    });
}

function recodewatch(x) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var insertedId = request.responseText; // this is the ID returned by PHP
            console.log("Inserted watch_log ID:", insertedId);

            // You can now use insertedId in your script
            // For example, redirect with the ID included:
            window.location = 'playviedio.php?recid=' + x + '&logid=' + insertedId;
        }
    };

    request.open("GET", "RecodewatchListProcess.php?Recodid=" + x, true);
    request.send();
}

function searchTackUser() {
    var serarch = document.getElementById("searchUser").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }

    }
    request.open("GET", "SearchTrackUserProcess.php?search=" + serarch, true);
    request.send();
}