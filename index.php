<?php
// ===== Day 4: Student Performance Management System =====

// Indexed array of subjects
$subjects = ["Tamil", "English", "Maths", "Science", "Social"];

// Indexed array of students; each student is an associative array
$students = [
    ["name" => "Dharshini S",    "roll" => 101, "course" => "B.E CSE", "marks" => ["Tamil"=>85, "English"=>78, "Maths"=>92, "Science"=>88, "Social"=>80]],
    ["name" => "Manimegalai M",   "roll" => 102, "course" => "B.E CSE",     "marks" => ["Tamil"=>95, "English"=>91, "Maths"=>98, "Science"=>93, "Social"=>90]],
    ["name" => "Sabari M", "roll" => 103, "course" => "B.Tech IT", "marks" => ["Tamil"=>60, "English"=>55, "Maths"=>30, "Science"=>64, "Social"=>70]],
    ["name" => "Shai S",   "roll" => 104, "course" => "B.E ECE",     "marks" => ["Tamil"=>72, "English"=>68, "Maths"=>75, "Science"=>70, "Social"=>66]],
    ["name" => "Srima P",  "roll" => 105, "course" => "B.E CSE", "marks" => ["Tamil"=>40, "English"=>38, "Maths"=>45, "Science"=>50, "Social"=>42]],
];

// ----- Functions -----

// Total of all subject marks
function calculateTotal($marks) {
    $total = 0;
    foreach ($marks as $mark) {
        $total += $mark;
    }
    return $total;
}

// Average marks
function calculateAverage($marks) {
    return calculateTotal($marks) / count($marks);
}

// Grade based on average
function calculateGrade($average) {
    if ($average >= 90) return "A";
    if ($average >= 75) return "B";
    if ($average >= 50) return "C";
    return "Fail";
}

// Fail if any subject is below 35
function checkStatus($marks) {
    foreach ($marks as $mark) {
        if ($mark < 35) return "Fail";
    }
    return "Pass";
}

// Table header row
function displayHeader($subjects) {
    echo "<tr><th>Roll No</th><th>Name</th><th>Course</th>";
    foreach ($subjects as $subject) {
        echo "<th>$subject</th>";
    }
    echo "<th>Total</th><th>Average</th><th>Grade</th><th>Status</th></tr>";
}

// One student's details as a table row
function displayStudent($student, $subjects) {
    $average = calculateAverage($student["marks"]);
    $status  = checkStatus($student["marks"]);

    echo "<tr><td>{$student['roll']}</td><td>{$student['name']}</td><td>{$student['course']}</td>";
    foreach ($subjects as $subject) {
        echo "<td>{$student['marks'][$subject]}</td>";
    }
    echo "<td>" . calculateTotal($student["marks"]) . "</td>";
    echo "<td>" . number_format($average, 2) . "</td>";
    echo "<td>" . calculateGrade($average) . "</td>";
    echo "<td class='" . strtolower($status) . "'>$status</td></tr>";
}

// Full table for a list of students
function displayTable($students, $subjects) {
    echo "<div class='scroll'><table>";
    displayHeader($subjects);
    foreach ($students as $student) {
        displayStudent($student, $subjects);
    }
    echo "</table></div>";
}

// ----- Bonus functions -----

// Sort by total marks, highest first
function sortByMarks($students) {
    usort($students, function ($a, $b) {
        return calculateTotal($b["marks"]) <=> calculateTotal($a["marks"]);
    });
    return $students;
}

// Topper among students who passed
function findTopper($students) {
    foreach (sortByMarks($students) as $student) {
        if (checkStatus($student["marks"]) == "Pass") return $student;
    }
    return null;
}

// Search by roll number
function searchStudent($students, $roll) {
    foreach ($students as $student) {
        if ($student["roll"] == $roll) return $student;
    }
    return null;
}

// Average of one subject across the class
function subjectAverage($students, $subject) {
    $marks = array_column(array_column($students, "marks"), $subject);
    return calculateAverage($marks);
}

// Average of all students' averages
function classAverage($students) {
    $averages = [];
    foreach ($students as $student) {
        $averages[] = calculateAverage($student["marks"]);
    }
    return calculateAverage($averages);
}

// Report card layout for one student
function reportCard($student) {
    $average = calculateAverage($student["marks"]);
    echo "<div class='card'><h3>Report Card</h3>";
    echo "<p><b>{$student['name']}</b> (Roll No {$student['roll']}), {$student['course']}</p><table>";
    echo "<tr><th>Subject</th><th>Marks</th></tr>";
    foreach ($student["marks"] as $subject => $mark) {
        echo "<tr><td>$subject</td><td>$mark</td></tr>";
    }
    echo "</table><p>Total: " . calculateTotal($student["marks"]);
    echo "<br>Average: " . number_format($average, 2);
    echo "<br>Grade: " . calculateGrade($average);
    echo "<br>Status: " . checkStatus($student["marks"]) . "</p></div>";
}

// Read the search input (digits only)
$roll = isset($_GET["roll"]) && is_string($_GET["roll"]) && ctype_digit($_GET["roll"]) ? $_GET["roll"] : "";
$topper = findTopper($students);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Performance Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Performance Management System</h1>

    <h2>Student Details</h2>
    <?php displayTable($students, $subjects); ?>

    <h2>Class Summary</h2>
    <?php if ($topper): ?>
        <p>Topper: <b><?php echo $topper["name"]; ?></b> (<?php echo calculateTotal($topper["marks"]); ?> marks)</p>
    <?php endif; ?>
    <p>Class average: <b><?php echo number_format(classAverage($students), 2); ?></b></p>
    <ul>
        <?php foreach ($subjects as $subject): ?>
            <li><?php echo $subject . " average: " . number_format(subjectAverage($students, $subject), 2); ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Students Sorted by Marks</h2>
    <?php displayTable(sortByMarks($students), $subjects); ?>

    <h2>Search by Roll Number</h2>
    <form method="get">
        <input type="number" name="roll" placeholder="Example: 102" value="<?php echo $roll; ?>" required>
        <button type="submit">Search</button>
    </form>
    <?php
    if ($roll !== "") {
        $found = searchStudent($students, $roll);
        if ($found) {
            reportCard($found);
        } else {
            echo "<p class='fail'>No student found with roll number $roll.</p>";
        }
    }
    ?>
</body>
</html>
<?php
/*
===== Self-Reflection Answers =====

Conceptual
1. A function is a named block of code that does one task and can be called many times.
2. An indexed array uses number keys (0, 1, 2). An associative array uses named keys ("name", "roll").
3. Functions reduce repeated code and make programs easier to read, test and fix.
4. A returned value can be stored, compared or passed to another function.

Code understanding
1. $students is an indexed array. Each item is an associative array with name, roll,
   course and a marks array (subject => mark).
2. The same function, like calculateTotal(), works for every student.

Critical thinking
1. Code gets repeated and long, and one change must be made in many places, which causes bugs.
2. Arrays hold many records in one structure and functions process them, so adding students
   needs no new logic. Later the arrays can be filled from a database.
*/
