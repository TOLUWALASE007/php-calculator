<?php include 'process.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Calculator</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
  <div class="bg-white p-8 rounded-2xl shadow-md w-96">
    <h1 class="text-2xl font-bold mb-6 text-center">PHP Calculator</h1>

    <form method="post" class="flex flex-col gap-4">
      <!-- First Number -->
      <input type="number" name="num01" 
             class="border rounded p-2" 
             placeholder="Enter first number" required>

      <!-- Operator -->
      <select name="oper" class="border rounded p-2">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
      </select>

      <!-- Second Number -->
      <input type="number" name="num02" 
             class="border rounded p-2" 
             placeholder="Enter second number" required>

      <!-- Submit -->
      <button type="submit" class="bg-blue-500 text-white rounded p-2 hover:bg-blue-600">
        Calculate
      </button>
    </form>

    <?php if ($result !== null): ?>
      <div class="mt-4 p-2 bg-gray-200 rounded text-center">
        Result: <strong><?= htmlspecialchars($result) ?></strong>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>


