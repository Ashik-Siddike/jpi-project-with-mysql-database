<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>View Students</title>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Student System</h1>
            <a href="index.php" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded">Add New Student</a>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Blood Group</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    require './connection.php';
                    $obj_student = new Student();
                    $query_result = $obj_student->select_all_student();
                    
                    while($student_info = mysqli_fetch_assoc($query_result)) { ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $student_info['id_no']?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $student_info['student_name']?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $student_info['phone_number']?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $student_info['blood_group']?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>