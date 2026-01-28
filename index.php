<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Junior Dev Onboarding</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f2f4f8;
            font-family: Arial, Helvetica, sans-serif;
        }

        .card {
            background: #ffffff;
            width: 350px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            text-align: center;
        }

        h1 {
            margin-bottom: 5px;
        }

        .bio {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            background: #e9eef3;
            margin: 5px 0;
            padding: 6px;
            border-radius: 5px;
        }

        button {
            margin-top: 15px;
            padding: 10px 15px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .system-info {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 13px;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Jeff S. Tud</h1>
    <p class="bio">
        Junior Software Engineer passionate about web development and learning modern technologies.
    </p>

    <h3>Technical Skills</h3>
    <ul>
        <li>HTML & CSS</li>
        <li>JavaScript</li>
        <li>PHP</li>
        <li>MySQL</li>
        <li>Git & GitHub</li>
    </ul>

    <button id="initBtn">Initialize System</button>

    <!-- PHP SYSTEM INFO (REQUIRED) -->
    <div class="system-info">
        <h3>Server Status: Online</h3>
        <p><strong>Date & Time:</strong> <?php echo date('F j, Y, g:i a'); ?></p>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
    </div>
</div>

<script>
    document.getElementById("initBtn").addEventListener("click", function () {
        alert("Welcome to the team! System initialized successfully.");
    });
</script>

</body>
</html>
