<?php
$count = (int) readline("How many numbers do you want to calculate with? ");



$numbers = [];

for ($i = 0; $i < $count; $i++) {
    $numbers[$i] = (float) readline("Enter number " . ($i + 1) . ": ");
}

$operation = readline("Enter operation (+, -, *, /): ");

$result = $numbers[0];

for ($i = 1; $i < $count; $i++) {
    switch ($operation) {
        case '+':
            $result += $numbers[$i];
            break;
        case '-':
            $result -= $numbers[$i];
            break;
        case '*':
            $result *= $numbers[$i];
            break;
        case '/':
            if ($numbers[$i] != 0) {
                $result /= $numbers[$i];
            } else {
                echo "Error: Division by zero.\n";
                exit;
            }
            break;
        default:
            echo "Invalid operation. Please enter +, -, *, or /.\n";
            exit;
    }
}

echo "Result: $result\n";
?>
