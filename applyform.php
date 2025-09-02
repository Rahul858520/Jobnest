<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            text-align: center;
        }
        input[type="text"], input[type="email"], input[type="tel"], input[type="file"], textarea, select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Job Application Form</h1>
    <form id="jobApplicationForm" action="https://api.web3forms.com/submit" method="post" enctype="multipart/form-data">
        <input type="hidden" name="access_key" value="5e8d3bb9-3e2c-4651-bbe8-ecc936727415">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required pattern="^\d{10}$" title="Please enter a valid 10-digit phone number">

       <!--  <label for="resume">Resume (PDF)</label>
        <input type="file" id="resume" name="resume" accept=".pdf" > -->

        <label for="job-position">Applying for Position</label>
        <input type="text" id="job-position" name="job-position" required>

        <label for="experience">Relevant Experience (in years)</label><br>
        <input type="number" id="experience" name="experience" min="0" required><br><br>

        <label for="education">Highest Education Level</label><br>
        <select id="education" name="education" required>
            <option value="">Select</option>
            <option value="high-school">High School</option>
            <option value="associate">Associate's Degree</option>
            <option value="bachelor">Bachelor's Degree</option>
            <option value="master">Master's Degree</option>
            <option value="doctorate">Doctorate</option>
            <option value="other">Other</option>
        </select>

        <input type="submit" value="Submit">
    </form>
</div>

<script>
    document.getElementById('jobApplicationForm').addEventListener('submit', function(event) {
        // Full Name Validation
        var fullName = document.getElementById('fullname').value;
        if (fullName.trim() === '') {
            alert('Full Name is required.');
            event.preventDefault();
            return;
        }

        // Email Validation
        var email = document.getElementById('email').value;
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
            return;
        }

        // Phone Number Validation
        var phone = document.getElementById('phone').value;
        var phonePattern = /^\d{10}$/;
        if (!phonePattern.test(phone)) {
            alert('Please enter a valid 10-digit phone number.');
            event.preventDefault();
            return;
        }

        // Resume Validation
        var resume = document.getElementById('resume').files[0];
        if (!resume) {
            alert('Please upload your resume in PDF format.');
            event.preventDefault();
            return;
        }

        // Job Position Validation
        var jobPosition = document.getElementById('job-position').value;
        if (jobPosition.trim() === '') {
            alert('Please enter the position you are applying for.');
            event.preventDefault();
            return;
        }

        // Relevant Experience Validation
        var experience = document.getElementById('experience').value;
        if (experience < 0 || experience.trim() === '') {
            alert('Please enter your relevant experience in years.');
            event.preventDefault();
            return;
        }

        // Education Validation
        var education = document.getElementById('education').value;
        if (education === '') {
            alert('Please select your highest education level.');
            event.preventDefault();
        }
    });
</script>

</body>
</html>
