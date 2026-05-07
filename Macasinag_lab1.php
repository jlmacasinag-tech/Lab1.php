<!DOCTYPE html>
<html>
<head>
    <title>Lab 1: Basic Form Creation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #FFB6D9, #FFC0CB);
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h1 {
            color: #FF69B4;
            text-align: center;
            margin-bottom: 10px;
        }
        .objective {
            background: #fff3cd;
            padding: 15px;
            border-left: 4px solid #ffc107;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .objective strong {
            color: #856404;
        }
        form {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 2px solid #FFB6D9;
        }
        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 16px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #FF69B4;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #FF69B4;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #FF1493;
        }
        .output {
            background: #e3f2fd;
            padding: 20px;
            border-left: 4px solid #FF69B4;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 18px;
            color: #0d47a1;
            font-weight: bold;
        }
        .instructions {
            background: #e8f5e9;
            padding: 15px;
            border-left: 4px solid #4caf50;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }
        .instructions ol {
            margin: 10px 0;
            padding-left: 20px;
        }
        .instructions li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🐘 Lab 1: Basic Form Creation</h1>
        
        <div class="objective">
            <strong>Objective:</strong> Create a simple HTML form and display user input using GET method.
        </div>
        
        <div class="instructions">
            <strong>Instructions:</strong>
            <ol>
                <li>Create a form with Name (text input) and Submit button</li>
                <li>Use the GET method</li>
                <li>Display the entered name using PHP</li>
            </ol>
        </div>
        
        <form method="get" action="">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>
            <input type="submit" value="Submit">
        </form>
        
        <?php
        // Check if the form was submitted and name parameter exists
        if(isset($_GET['name']) && !empty($_GET['name'])) {
            // Display the entered name with htmlspecialchars for security
            echo "<div class='output'>";
            echo "Hello, " . htmlspecialchars($_GET['name']) . "! 👋";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
