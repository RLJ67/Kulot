<?php
session_start();

// 1. Correct the Login Check
// Use !isset to redirect users who are NOT logged in.
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Safely get the role
$role = $_SESSION['role'] ?? '';

// 3. Display the Header (using htmlspecialchars for security)
echo "<h1>Welcome, " . htmlspecialchars($_SESSION['username']) . "!</h1>";
echo "<h2>Dashboard Controls</h2>";

// 4. Role-Based Access Control
if ($role === 'admin') {
    echo "<ul>
        <li><a href='role_Admin_ManageUsers.php'>Manage Users</a></li>
        <li><a href='role_admin_systemsettings.php'>System Settings</a></li>
    </ul>";
} elseif ($role === 'faculty') { 
    echo "<ul>
        <li><a href='role_faculty_uploadMaterial.php'>Upload Materials</a></li>
        <li><a href='role_faculty_ManageGrades.php'>Manage Grades</a></li>
    </ul>";
} elseif ($role === 'Student') {
    echo "<ul>
        <li><a href='role_Student_Viewing.php'>View Materials</a></li>
        <li><a href='role_Student_SubmitAssignment.php'>Submit Assignment</a></li>
    </ul>";
} else {
    echo "<p>No Dashboard Available for this role.</p>";
}

// 5. Add a Logout link so you can switch users easily
echo "<br><a href='logout.php'>Logout</a>";
?>