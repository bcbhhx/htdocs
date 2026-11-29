<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <link rel="stylesheet" href="style.css">
    <?php
    $FinalGrade=0.00;
    $computedgrade="No Grade Computer yet";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $prelim =$_POST["Prelim"];
        $midterm =$_POST["Midterm"];
        $finals=$_POST["Finals"];

        $FinalGrade=($prelim*.20)+($midterm*.30)+($finals*.50);

        if($FinalGrade>=90){
            $computedgrade="Exellent";
        }elseif($FinalGrade >=85 && $FinalGrade<=89.99  ){ 
            $computedgrade="Very Good";
        }elseif($FinalGrade >= 80 && $FinalGrade<=84.99  ){ 
            $computedgrade="Good";
        }elseif($FinalGrade   >= 75 && $FinalGrade<=79.99  ){ 
            $computedgrade ="Passed";
        }elseif($FinalGrade < 75){ 
            $computedgrade="Failed";
        }

    }



    ?>
    
</head>

<body>
<header class="headers">
    <div class="logo">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M80 259.8L289.2 345.9C299 349.9 309.4 352 320 352C330.6 352 341 349.9 350.8 345.9L593.2 246.1C602.2 242.4 608 233.7 608 224C608 214.3 602.2 205.6 593.2 201.9L350.8 102.1C341 98.1 330.6 96 320 96C309.4 96 299 98.1 289.2 102.1L46.8 201.9C37.8 205.6 32 214.3 32 224L32 520C32 533.3 42.7 544 56 544C69.3 544 80 533.3 80 520L80 259.8zM128 331.5L128 448C128 501 214 544 320 544C426 544 512 501 512 448L512 331.4L369.1 390.3C353.5 396.7 336.9 400 320 400C303.1 400 286.5 396.7 270.9 390.3L128 331.4z"/></svg>    
    <h1>Student Grade Calculator</h1>
    </div>
    <div class="nav">
        <a href="Index.html">Home</a>
        <a href="About.html">About</a>
    </div>
</header>
<section class="MainHeading">
    <h1>Calculate Your Final Grade</h1>
    <p>Enter your scores and let us compute your final grade based on the given weightings.</p>

</section>
<section class="container">
<section class="MainCalculator">
    <div class="Top">
    <form class="StudentForm" method="POST">
        <div class="StudentInfo">
        <h2>Student Information</h2>
        <label for="name">Student Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name"required>
        </div>
        <div class="StudentGrades">
        <h2>Grades</h2>
        <div class="justify">
        <label for="Prelim">Prelim Grade</label>
        <input type="number" id="Prelim" name="Prelim" min="0" max="100" placeholder="0-100" required>
        <p>(20%)</p>
        </div>
        <div class="justify">
        <label for="Midterm">Midterm Grade</label>
        <input type="number" id="Midterm" name="Midterm" min="0" max="100" placeholder="0-100" required>
        <p>(30%)</p>
        </div>
        <div class="justify">
        <label for="Finals">Finals Grade</label>
        <input type="number" id="Finals" name="Finals" min="0" max="100" placeholder="0-100" required>
        <p>(50%)</p>
        </div>
        
        </div>
        <button name="button"type="submit">Compute Final Grade</button>
    </form>
    <div class="GradingSystem">
        <h2>Grading System</h2>
        <p>This calculator uses the following weight distribution:</p>
        <table>
            <tr>
                <th>Component</th>
                <th>Weight</th>
            </tr>
            <tr>
                <td>Prelim</td>
                <td>20%</td>
            </tr>
            <tr>
                <td>Midterm</td>
                <td>30%</td>
            </tr>
            <tr>
                <td>Finals</td>
                <td>50%</td>
            </tr>
        </table>
        <p>Note: Your Final grade will be displayed <br>with 
            the corresponding remark based on <br>the grading system below.</p>
        <div class="Grading Scale">
            <h2>Grading Scale</h2>
            <p>90-100: Excellent</p>
            <p>85-89: Very Good</p>
            <p>80-84: Good</p>
            <p>75-79: Passed</p>
            <p>Below 75: Failed</p>

        </div>    
    </div>
    </div>
    <div class="FinalGrade">
        <h2>Your Final Grade</h2>
        <h1 id="finalGrade"><?php echo number_format($FinalGrade,2); ?></h1>
        <p id="remark"><?php echo $computedgrade; ?></p>

    </div>
</section>
</section>
<footer>
    <p>&copy; 2025 Student Grade Calculator | Built with HTML, CSS, and PHP</p>
</body>