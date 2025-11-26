<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download linear_search.php</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        .download-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            font-weight: 600;
        }
        .download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .download-btn:active {
            transform: translateY(0);
        }
        .code-preview {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            max-height: 400px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
        }
        .info {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success {
            background: #e8f5e9;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📥 Linear Search PHP File</h1>
        <p class="subtitle">Click the button below to download linear_search.php</p>
        
        <div class="info">
            <strong>📋 File Details:</strong><br>
            • Filename: <code>linear_search.php</code><br>
            • Contains: Linear Search algorithm implementation<br>
            • Function: <code>linearSearch($array, $target)</code><br>
            • Ready to run with PHP CLI
        </div>

        <button class="download-btn" onclick="downloadFile()">
            ⬇️ Download linear_search.php
        </button>

        <div class="success" id="successMsg">
            ✅ File downloaded successfully! Check your downloads folder.
        </div>

        <h3 style="margin-top: 30px;">Code Preview:</h3>
        <div class="code-preview">
<?php
/**
 * Linear Search Algorithm Implementation
 * 
 * This program demonstrates a linear search algorithm that sequentially
 * checks each element in an array until the target value is found or
 * the end of the array is reached.
 */

/**
 * Performs a linear search on an array
 * 
 * Linear Search Algorithm:
 * 1. Start from the first element (index 0)
 * 2. Compare each element with the target value
 * 3. If a match is found, return the index
 * 4. If no match is found after checking all elements, return -1
 * 
 * Time Complexity: O(n) where n is the number of elements
 * Space Complexity: O(1)
 * 
 * @param array $array The array to search through
 * @param mixed $target The value to search for
 * @return int The index of the found element, or -1 if not found
 */
function linearSearch($array, $target) {
    // Get the length of the array
    $length = count($array);
    
    // Iterate through each element in the array
    for ($i = 0; $i < $length; $i++) {
        // Check if current element matches the target
        if ($array[$i] == $target) {
            // Return the index where target was found
            return $i;
        }
    }
    
    // Target not found in array, return -1
    return -1;
}

// Create an array with at least 10 elements
$numbers = array(12, 45, 7, 23, 56, 89, 34, 67, 25, 91, 15, 78);

// Display the array contents
echo "Array contents: ";
echo implode(", ", $numbers) . "\n\n";

// Get user input
echo "Enter value to search: ";

// Read input from command line
$handle = fopen("php://stdin", "r");
$userInput = trim(fgets($handle));
fclose($handle);

// Convert input to integer if it's numeric
if (is_numeric($userInput)) {
    $searchValue = (int)$userInput;
} else {
    $searchValue = $userInput;
}

// Perform linear search
$result = linearSearch($numbers, $searchValue);

// Display the result
if ($result != -1) {
    echo "$searchValue found at index $result.\n";
} else {
    echo "$searchValue not found in the array.\n";
}

?>
        </div>

        <div class="info" style="margin-top: 20px;">
            <strong>💡 How to run:</strong><br>
            Open terminal/command prompt and type:<br>
            <code style="background: white; padding: 5px; border-radius: 3px; display: inline-block; margin-top: 5px;">php linear_search.php</code>
        </div>
    </div>

    <script>
        function downloadFile() {
            const phpCode = `<?php
/**
 * Linear Search Algorithm Implementation
 * 
 * This program demonstrates a linear search algorithm that sequentially
 * checks each element in an array until the target value is found or
 * the end of the array is reached.
 */

/**
 * Performs a linear search on an array
 * 
 * Linear Search Algorithm:
 * 1. Start from the first element (index 0)
 * 2. Compare each element with the target value
 * 3. If a match is found, return the index
 * 4. If no match is found after checking all elements, return -1
 * 
 * Time Complexity: O(n) where n is the number of elements
 * Space Complexity: O(1)
 * 
 * @param array $array The array to search through
 * @param mixed $target The value to search for
 * @return int The index of the found element, or -1 if not found
 */
function linearSearch($array, $target) {
    // Get the length of the array
    $length = count($array);
    
    // Iterate through each element in the array
    for ($i = 0; $i < $length; $i++) {
        // Check if current element matches the target
        if ($array[$i] == $target) {
            // Return the index where target was found
            return $i;
        }
    }
    
    // Target not found in array, return -1
    return -1;
}

// Create an array with at least 10 elements
$numbers = array(12, 45, 7, 23, 56, 89, 34, 67, 25, 91, 15, 78);

// Display the array contents
echo "Array contents: ";
echo implode(", ", $numbers) . "\\n\\n";

// Get user input
echo "Enter value to search: ";

// Read input from command line
$handle = fopen("php://stdin", "r");
$userInput = trim(fgets($handle));
fclose($handle);

// Convert input to integer if it's numeric
if (is_numeric($userInput)) {
    $searchValue = (int)$userInput;
} else {
    $searchValue = $userInput;
}

// Perform linear search
$result = linearSearch($numbers, $searchValue);

// Display the result
if ($result != -1) {
    echo "$searchValue found at index $result.\\n";
} else {
    echo "$searchValue not found in the array.\\n";
}

?>`;

            const blob = new Blob([phpCode], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'linear_search.php';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            // Show success message
            document.getElementById('successMsg').style.display = 'block';
            setTimeout(() => {
                document.getElementById('successMsg').style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>