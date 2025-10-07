<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Resume</title>
    <style>
        body {
            background: #eee
        }

        #regForm {
            background-color: #ffffff;
            margin: 50px auto;
            font-family: Raleway;
            padding: 60px;
            border-radius: 10px;
            width: 80%
        }

        #register {

            color: #6A1B9A;
        }

        h1 {
            text-align: center
        }

        .tab input:focus {

            border: 1px solid #6a1b9a !important;
            outline: none;
        }

        input.invalid {

            border: 1px solid #e03a0666;
        }

        .tab {
            display: none
        }

        button {
            background-color: #6A1B9A;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 17px;
            font-family: Raleway;
            cursor: pointer
        }

        button:hover {
            opacity: 0.8
        }

        button:focus {

            outline: none !important;
        }

        #prevBtn {
            background-color: #bbbbbb
        }


        .all-steps {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 30px;
            width: 100%;
            display: inline-flex;
            justify-content: center;
        }

        .step {
            height: 40px;
            width: 100px;
            margin: 0 2px;
            background-color: #bbbbbb;
            border: none;
            /* border-radius: 50%; */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 15px;
            color: #6a1b9a;
            opacity: 0.5;
        }

        .step.active {
            opacity: 1
        }


        .step.finish {
            color: #fff;
            background: #6a1b9a;
            opacity: 1;

        }



        .all-steps {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 30px
        }

        .thanks-message {
            display: none
        }

        /* Container */
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        /* Group */
        .form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        /* Labels */
        .form-group label {
            margin-bottom: 6px;
            font-size: 18px;
            color: #333;
        }

        /* Inputs */
        .form-group input {
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }

        .form-group input:hover {
            border-color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <div>
            <div>
                <form id="regForm" method="post" action={{ url('/submitresume') }}>
                    @csrf
                    <h1 id="register">Resume Form</h1>
                    <div class="all-steps" id="all-steps">
                        <span class="step">Basic Informations</span>
                        <span class="step">About You</span>
                        <span class="step">Education</span>
                        <span class="step">Work Experience</span>
                        <span class="step">Skills</span>
                        <span class="step">Certificate</span>
                    </div>
                    <!-- Basic Informations -->
                    <div class="tab">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fname1">First Name</label>
                                <input id="fname1" placeholder="Enter first name..." name="fname" />
                            </div>
                            <div class="form-group">
                                <label for="fname2">Last Name</label>
                                <input id="fname2" placeholder="Enter last name..." name="lname" />
                            </div>
                        </div>
                        <h2>Contact Informations</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fname1">Phone Number</label>
                                <input id="fname1" placeholder="Enter Phone no..." name="phoneno" />
                            </div>
                            <div class="form-group">
                                <label for="fname2">Address</label>
                                <input id="fname2" placeholder="Enter address..." name="address" />
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fname1">Email</label>
                                <input id="fname1" type="email" placeholder="Enter Email address..." name="email" />
                            </div>
                        </div>
                    </div>
                    <!-- About You -->
                    <div class="tab">
                        <h2>Tell Me About You.</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <textarea name="about" style="height:200px;"></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Education -->
                    <div class="tab">
                        <!-- <h2>Education Details</h2> -->

                        <!-- High School -->
                        <h3>High School (10th)</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="school_name">School Name</label>
                                <input id="school_name" placeholder="Enter School Name..." name="school_name" />
                            </div>
                            <div class="form-group">
                                <label for="school_board">Board</label>
                                <input id="school_board" placeholder="Enter Board (CBSE/ICSE/State)"
                                    name="school_board" />
                            </div>
                            <div class="form-group">
                                <label for="school_year">Year of Passing</label>
                                <input type="number" id="school_year" placeholder="e.g. 2020" name="school_year" />
                            </div>
                            <div class="form-group">
                                <label for="school_marks">Percentage/CGPA</label>
                                <input id="school_marks" placeholder="e.g. 85% or 9.2 CGPA" name="school_marks" />
                            </div>
                        </div>

                        <!-- Secondary School -->
                        <h3>Higher Secondary (12th)</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="college_name">College/School Name</label>
                                <input id="college_name" placeholder="Enter College Name..." name="college_name" />
                            </div>
                            <div class="form-group">
                                <label for="college_board">Board</label>
                                <input id="college_board" placeholder="Enter Board (CBSE/ICSE/State)"
                                    name="college_board" />
                            </div>
                            <div class="form-group">
                                <label for="college_stream">Stream</label>
                                <input id="college_stream" placeholder="Science/Commerce/Arts" name="college_stream" />
                            </div>
                            <div class="form-group">
                                <label for="college_year">Year of Passing</label>
                                <input type="number" id="college_year" placeholder="e.g. 2022" name="college_year" />
                            </div>
                            <div class="form-group">
                                <label for="college_marks">Percentage/CGPA</label>
                                <input id="college_marks" placeholder="e.g. 88% or 9.0 CGPA" name="college_marks" />
                            </div>
                        </div>

                        <!-- Graduation -->
                        <h3>Graduation</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="grad_university">University/College</label>
                                <input id="grad_university" placeholder="Enter University/College Name..."
                                    name="grad_university" />
                            </div>
                            <div class="form-group">
                                <label for="grad_degree">Degree</label>
                                <input id="grad_degree" placeholder="e.g. B.Tech, B.Sc, B.Com" name="grad_degree" />
                            </div>
                            <div class="form-group">
                                <label for="grad_stream">Stream/Specialization</label>
                                <input id="grad_stream" placeholder="e.g. Computer Science, Physics"
                                    name="grad_stream" />
                            </div>
                            <div class="form-group">
                                <label for="grad_year">Year of Passing</label>
                                <input type="number" id="grad_year" placeholder="e.g. 2025" name="grad_year" />
                            </div>
                            <div class="form-group">
                                <label for="grad_marks">Percentage/CGPA</label>
                                <input id="grad_marks" placeholder="e.g. 75% or 8.5 CGPA" name="grad_marks" />
                            </div>
                        </div>
                    </div>
                    <!-- Work Experience -->
                    <div class="tab">
                        <h2>Work Experience</h2>
                        <div id="experience-container">
                            <!-- Work Experience 1 -->
                            <div class="experience-block form-row">
                                <div class="form-group">
                                    <label>Company Name</label>
                                    <input type="text" name="company[]" placeholder="Enter Company Name" />
                                </div>
                                <div class="form-group">
                                    <label>Job Title / Role</label>
                                    <input type="text" name="role[]" placeholder="Enter Job Title" />
                                </div>
                                <div class="form-group">
                                    <label>Duration</label>
                                    <input type="text" name="duration[]" placeholder="e.g. Jan 2021 - Dec 2023" />
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description[]" placeholder="Describe your work..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Add button -->
                        <button type="button" id="add-experience" style="margin-top:10px;">➕ Add Experience</button>
                    </div>
                    <!-- Skills -->
                    <div class="tab">
                        <h2>Skills</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="skill1">Skill 1</label>
                                <input id="skill1" type="text" placeholder="Enter Skill 1" name="skills[]" />
                            </div>
                            <div class="form-group">
                                <label for="skill2">Skill 2</label>
                                <input id="skill2" type="text" placeholder="Enter Skill 2" name="skills[]" />
                            </div>
                            <div class="form-group">
                                <label for="skill3">Skill 3</label>
                                <input id="skill3" type="text" placeholder="Enter Skill 3" name="skills[]" />
                            </div>
                            <div class="form-group">
                                <label for="skill4">Skill 4</label>
                                <input id="skill4" type="text" placeholder="Enter Skill 4" name="skills[]" />
                            </div>
                        </div>
                    </div>
                    <!-- Certificate -->
                    <div class="tab">
                        <h2>Certificates</h2>
                        <div id="certificate-container">
                            <!-- Certificate 1 -->
                            <div class="certificate-block form-row">
                                <div class="form-group">
                                    <label>Certificate Name</label>
                                    <input type="text" name="certificate_name[]" placeholder="Enter Certificate Name" />
                                </div>
                                <div class="form-group">
                                    <label>Issuing Organization</label>
                                    <input type="text" name="certificate_org[]" placeholder="Enter Organization Name" />
                                </div>
                                <div class="form-group">
                                    <label>Year of Completion</label>
                                    <input type="number" name="certificate_year[]" placeholder="e.g. 2024" />
                                </div>
                                <div class="form-group">
                                    <label>Certificate ID / URL (optional)</label>
                                    <input type="text" name="certificate_url[]" placeholder="Enter ID or URL" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="overflow:auto;" id="nextprevious">
                        <div style="float:right;">
                            <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                            <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                            <button type="submit" id="submitBtn" style="display:none;">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        var currentTab = 0;
        document.addEventListener("DOMContentLoaded", function (event) {
            showTab(currentTab);
        });

        function showTab(n) {
            var x = document.getElementsByClassName("tab");
            x[n].style.display = "block";

            if (n == 0) {
                document.getElementById("prevBtn").style.display = "none";
            } else {
                document.getElementById("prevBtn").style.display = "inline";
            }

            if (n == (x.length - 1)) {
                document.getElementById("nextBtn").style.display = "none";   // hide Next
                document.getElementById("submitBtn").style.display = "inline"; // show Submit
            } else {
                document.getElementById("nextBtn").style.display = "inline";
                document.getElementById("submitBtn").style.display = "none";
            }

            fixStepIndicator(n);
        }

        function nextPrev(n) {
            var x = document.getElementsByClassName("tab");
            if (n == 1 && !validateForm()) return false;
            x[currentTab].style.display = "none";
            currentTab = currentTab + n;
            if (currentTab >= x.length) {

                document.getElementById("nextprevious").style.display = "none";
                document.getElementById("all-steps").style.display = "none";
                document.getElementById("register").style.display = "none";
                document.getElementById("text-message").style.display = "block";




            }
            showTab(currentTab);
        }

        function validateForm() {
            var x, y, i, valid = true;
            x = document.getElementsByClassName("tab");
            y = x[currentTab].getElementsByTagName("input");
            for (i = 0; i < y.length; i++) {
                if (y[i].value == "") {
                    y[i].className += " invalid";
                    valid = false;
                }


            }
            if (valid) {
                document.getElementsByClassName("step")[currentTab].className += " finish";
            }
            return valid;
        }

        function fixStepIndicator(n) {
            var i, x = document.getElementsByClassName("step");
            for (i = 0; i < x.length; i++) {
                x[i].className = x[i].className.replace(" active", "");
            }
            x[n].className += " active";
        }
    </script>
    <script>
        const container = document.getElementById("experience-container");
        const addBtn = document.getElementById("add-experience");
        let count = 1; // already have 1 block

        addBtn.addEventListener("click", () => {
            if (count >= 3) {
                alert("You can only add up to 3 work experiences.");
                return;
            }
            count++;

            const newBlock = document.createElement("div");
            newBlock.classList.add("experience-block");
            newBlock.innerHTML = `
      <hr />
      <div class="form-row">
      <div class="form-group">
        <label>Company Name</label>
        <input type="text" name="company[]" placeholder="Enter Company Name" />
      </div>
      <div class="form-group">
        <label>Job Title / Role</label>
        <input type="text" name="role[]" placeholder="Enter Job Title" />
      </div>
      <div class="form-group">
        <label>Duration</label>
        <input type="text" name="duration[]" placeholder="e.g. Jan 2021 - Dec 2023" />
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description[]" placeholder="Describe your work..."></textarea>
      </div>
        </div>
    `;
            container.appendChild(newBlock);
        });
    </script>
</body>

</html>