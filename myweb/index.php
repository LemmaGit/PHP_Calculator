<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Calculator</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .calculator {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      text-align: center;
      margin-left:auto;
      margin-right:auto;
      width: 100%;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .calculator-container {
        max-width: 450px;
    margin-block:20px;  
    }
    .calculator:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    h1 {
      margin-bottom: 30px;
      color: #333;
      font-size: 32px;
      font-weight: 600;
      background: linear-gradient(135deg, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    form {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
      gap: 15px;
    }

    .input-group {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    input, select, button {
      padding: 15px 20px;
      width: 100%;
      border: 2px solid #e1e5ee;
      border-radius: 12px;
      font-size: 16px;
      outline: none;
      transition: all 0.3s ease;
      background: white;
    }

    input:focus, select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
    }

    input::placeholder {
      color: #a0a4b8;
    }

    select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px;
      cursor: pointer;
    }

    button {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      cursor: pointer;
      font-weight: 600;
      letter-spacing: 0.5px;
      margin-top: 10px;
      position: relative;
      overflow: hidden;
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    button:active {
      transform: translateY(-1px);
    }

    button::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 5px;
      height: 5px;
      background: rgba(255, 255, 255, 0.5);
      opacity: 0;
      border-radius: 100%;
      transform: scale(1, 1) translate(-50%);
      transform-origin: 50% 50%;
    }

    button:focus:not(:active)::after {
      animation: ripple 1s ease-out;
    }

    @keyframes ripple {
      0% {
        transform: scale(0, 0);
        opacity: 0.5;
      }
      100% {
        transform: scale(20, 20);
        opacity: 0;
      }
    }

    h2 {
      margin-top: 25px;
      color: #333;
      font-size: 24px;
      font-weight: 500;
    }

    .result {
      color: #10b981;
      background: rgba(16, 185, 129, 0.1);
      padding: 15px;
      border-radius: 12px;
      border: 2px solid #10b981;
      animation: fadeIn 0.5s ease;
    }

    .error {
      color: #ef4444;
      background: rgba(239, 68, 68, 0.1);
      padding: 15px;
      border-radius: 12px;
      border: 2px solid #ef4444;
      animation: shake 0.5s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes shake {
      0%, 100% {
        transform: translateX(0);
      }
      25% {
        transform: translateX(-5px);
      }
      75% {
        transform: translateX(5px);
      }
    }

    @media (max-width: 480px) {
      .calculator {
        padding: 30px 20px;
        margin: 10px;
      }
      
      h1 {
        font-size: 28px;
      }
      
      input, select, button {
        padding: 12px 15px;
      }
    }
  </style>
</head>
<body class="calculator">
  <div class="calculator-container">
    <h1>Simple Calculator</h1>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="calc-form">
      <div class="input-group">
        <input type="text" name="number01" placeholder="Enter first number" required>
      </div>
      
      <div class="input-group">
        <select name="operator">
          <option value="+">Addition (+)</option>
          <option value="-">Subtraction (-)</option>
          <option value="*">Multiplication (*)</option>
          <option value="/">Division (/)</option>
        </select>
      </div>
      
      <div class="input-group">
        <input type="text" name="number02" placeholder="Enter second number" required>
      </div>
      
      <button type="submit">Calculate</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['number01'], $_POST['number02'], $_POST['operator'])) {
        $num1 = filter_input(INPUT_POST, 'number01', FILTER_VALIDATE_FLOAT);
        $num2 = filter_input(INPUT_POST, 'number02', FILTER_VALIDATE_FLOAT);
        $operator = htmlspecialchars($_POST['operator']);
        $result = 0;

        if (is_numeric($num1) && is_numeric($num2)) {
            switch ($operator) {
                case "+":
                    $result = $num1 + $num2;
                    break;
                case "-":
                    $result = $num1 - $num2;
                    break;
                case "*":
                    $result = $num1 * $num2;
                    break;
                case "/":
                    if ($num2 != 0) {
                        $result = $num1 / $num2;
                    } else {
                        echo "<h2 class='error'>Error: Division by zero</h2>";
                        exit;
                    }
                    break;
                default:
                    echo "<h2 class='error'>Error: Invalid operator</h2>";
                    exit;
            }
            echo "<h2 class='result'>Result: " . htmlspecialchars($result) . "</h2>";
        } else {
            echo "<h2 class='error'>Error: Please enter valid numbers</h2>";
        }
    }
    ?>
  </div>
</body>
</html>