<?php
session_start();

$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$old_data = isset($_SESSION['old_data']) ? $_SESSION['old_data'] : [];
$success = isset($_SESSION['success']) ? $_SESSION['success'] : null;

unset($_SESSION['errors']);
unset($_SESSION['old_data']);
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Planificator Intalniri</title>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-8">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-2xl">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Planificator de Intalniri</h1>
        <p class="text-center text-gray-600 mb-8">Completează detaliile intalnirii</p>
        
        <?php if($success): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md border border-green-300">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form action="handlers/meeting.handler.php" method="post" class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Titlu </label>
                <input type="text" name="title" id="title" placeholder="Prezentare proiect"
                    value="<?php echo isset($old_data['title']) ? htmlspecialchars($old_data['title']) : ''; ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php if(isset($errors['title'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo $errors['title']; ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700">Data </label>
                <input type="date" name="date" id="date"
                    value="<?php echo isset($old_data['date']) ? htmlspecialchars($old_data['date']) : ''; ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php if(isset($errors['date'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo $errors['date']; ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700">Ora de inceput </label>
                <input type="time" name="start_time" id="start_time"
                    value="<?php echo isset($old_data['start_time']) ? htmlspecialchars($old_data['start_time']) : ''; ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php if(isset($errors['start_time'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo $errors['start_time']; ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700">Durata (minute) </label>
                <input type="number" name="duration" id="duration" min="15" max="480" step="15" placeholder="60"
                    value="<?php echo isset($old_data['duration']) ? htmlspecialchars($old_data['duration']) : ''; ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php if(isset($errors['duration'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo $errors['duration']; ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="meeting_type" class="block text-sm font-medium text-gray-700">Tipul intalnirii </label>
                <select name="meeting_type" id="meeting_type"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Selecteaza tipul</option>
                    <option value="online" <?php echo (isset($old_data['meeting_type']) && $old_data['meeting_type'] === 'online') ? 'selected' : ''; ?>>Online</option>
                    <option value="office" <?php echo (isset($old_data['meeting_type']) && $old_data['meeting_type'] === 'office') ? 'selected' : ''; ?>>Office</option>
                    <option value="cafe" <?php echo (isset($old_data['meeting_type']) && $old_data['meeting_type'] === 'cafe') ? 'selected' : ''; ?>>Cafe</option>
                </select>
                <?php if(isset($errors['meeting_type'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo $errors['meeting_type']; ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Programează Intalnirea
            </button>
        </form>
    </div>
</body>
</html>