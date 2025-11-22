<?php 
    // Check if the user is logged in
if(isset($_SESSION['username'])) {
    // Sanitize the username to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    
    // Prepare and execute the SQL query to fetch user's name
    $sql = "SELECT * FROM admin_login_tbl WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    
  // Check if query executed successfully and user exists
  if($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $gender = $row['gender'];
    $password = $row['password'];
    $name = $row['name'];

        
        
        
    } else {
        // Redirect to login page if user does not exist
        header("Location: login.php");
        exit();
    }
} else {
    // Redirect to login page if user is not logged in
    header("Location: login.php");
    exit();

}

$activePage = basename($_SERVER['PHP_SELF'], ".php");

?>

<!doctype html>
<html lang="en">

<head>
  <title>ABC INSTITUTE</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!--Upper Icon-->
  <link rel="shortcut icon" type="dp" href="../../../pics/graduate.png">

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style-template.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
        
        <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>
        <a href="../../../admin/welcome.php"><img src="../../../pics/L4.png" alt="" class="logos"></a>
        

        <nav class="header-nav ms-auto">

            
            <ul class="d-flex align-items-center">
            
            <a href="../../../admin/welcome.php"><li>Home</li></a>
            <a href="../../../admin/index.php"><li>Logout</li></a>
            <div class="animation start-home"></div>
            </ul>
        </nav>

    </header><!-- End Header -->

    <!-- =========================================================== left-side bar begin =========================================================== -->

    <div class="sidebar">
        <!-- header section -->
        <header>

            <!-- welcome -->
            <h1 class="welcome">Welcome,  <span><?php echo isset($name) ? $name : ''; ?></span></h1>

        </header>

        <!-- Menu Items -->
        <div class="menu">

             <!-- Student Management-->
             <div class="item">
                <a class="sub-btn"><i class="fa-solid fa-user-plus"></i>Manage Student
                    <!-- Dropdown -->
                </a>
                <div class="sub-menu">
                    <a href="../../../admin/addStudent/addStudent.php" class="sub-item <?php echo $activePage == 'addStudent' ? 'active' : ''; ?>"></i>Add Students</a>
                    <a href="../../../admin/studentSearch/studentSearch.php" class="sub-item <?php echo $activePage == 'studentSearch' ? 'active' : ''; ?>">Student Search</a>
                </div>
            </div>

            <!-- Payment links removed -->

            <!-- Add Lecturers -->
            <div class="item">
                <a href="../../../admin/addLecs/addLecturer.php" class="sub-item <?php echo $activePage == 'addLecturer' ? 'active' : ''; ?>"><i class="fa-solid fa-person-chalkboard"></i>Manage Lecturers</a>
            </div>
            
            <!-- Class Schedule Category -->
            <div class="item">
                    <a href="../../../admin/class schedule/class_schedule.php" class="sub-item <?php echo $activePage == 'class_schedule' ? 'active' : ''; ?>"><i class="far fa-calendar-alt"></i>Class Schedule</a>
            </div>


             <!-- Exam Category -->
             <div class="item">
                <a class="sub-btn"><i class="fa-solid fa-book-open"></i>Manage Courses
                    <!-- Dropdown -->
                </a>
                <div class="sub-menu">
                    <a href="../../../admin/addCourse/addCourse.php" class="sub-item <?php echo $activePage == 'addCourse' ? 'active' : ''; ?>">Courses</a>
                    <a href="../../../admin/Course modules/modules.php" class="sub-item <?php echo $activePage == 'modules' ? 'active' : ''; ?>">Course Modules </a>
                    <a href="../../../admin/course Materials/coursematerials.php" class="sub-item <?php echo $activePage == 'coursematerials' ? 'active' : ''; ?>">Course Materials </a>
                </div>
            </div>

            <!-- Add Batch -->
            <div class="item">
                <a href="../../../admin/addBatch/addBatch.php" class="sub-item <?php echo $activePage == 'addBatch' ? 'active' : ''; ?>"><i class="fa-solid fa-people-group"></i>Manage Batches</a>
            </div>
            
            <!-- Assignments Category -->
            <div class="item">
                <a class="sub-btn"><i class="fas fa-swatchbook"></i>Assignments
                    <!-- Dropdown -->
                </a>
                <div class="sub-menu">
                  <a href="../../../admin/AssignmentSection/assignmentSchedule/assignment_schedule.php" class="sub-item <?php echo $activePage == 'assignment_schedule' ? 'active' : ''; ?>">Assignment Schedule</a>
                  <!-- <a href="../../../admin/AssignmentSection/assignmentSubmission/assignment_submission.php" class="sub-item">Submissions Management</a> -->
                  <a href="../../../admin/AssignmentSection/mitigation requests/mitigation.php" class="sub-item <?php echo $activePage == 'mitigation' ? 'active' : ''; ?>">Mitigation Requests</a>
              </div>
            </div>

            <!-- Exam links removed -->


            <!-- Viva removed -->

            <!-- Results removed -->

            <!-- Library removed -->

            <!-- Graduation removed -->
            
            <!-- Membership links removed -->

            <!-- Notice removed -->

            <!-- Call Center link removed -->

            <!-- Evaluation removed -->

            <!-- Vacancies removed -->


        </div>
    </div>

    <!-- =========================================================== left-side bar finish =========================================================== -->

</body>

<!-- Jquery CDN link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
        $(document).ready(function(){
            var timeout;
            //Jquery for sub-menu
            $('.sub-btn').hover(function(){
                clearTimeout(timeout); // Clear any existing timeout
                $(this).next('.sub-menu').slideDown();
                $(this).find('.dropdown').addClass('rotate');
            }, function(){
                var $submenu = $(this).next('.sub-menu');
                timeout = setTimeout(function(){
                    $submenu.slideUp();
                }, 300); // Adjust delay time as needed
                $(this).find('.dropdown').removeClass('rotate');
            });
    
            // Keep submenu open when hovering over it
            $('.sub-menu').hover(function(){
                clearTimeout(timeout); // Clear any existing timeout
            }, function(){
                $(this).slideUp();
                $('.sub-btn').find('.dropdown').removeClass('rotate');
            });
    
            // Close all submenus when mouse pointer moves outside
            $(document).on('mouseover', function(e){
                if (!$(e.target).closest('.sidebar').length) {
                    $('.sub-menu').slideUp();
                    $('.sub-btn').find('.dropdown').removeClass('rotate');
                }
            });
        });
</script>

<script>
    (function() {
        "use strict";

        /**
         * Easy selector helper function
         */
        const select = (el, all = false) => {
            el = el.trim()
            if (all) {
            return [...document.querySelectorAll(el)]
            } else {
            return document.querySelector(el)
            }
        }

        /**
         * Easy event listener function
         */
        const on = (type, el, listener, all = false) => {
            if (all) {
            select(el, all).forEach(e => e.addEventListener(type, listener))
            } else {
            select(el, all).addEventListener(type, listener)
            }
        }

        /**
         * Easy on scroll event listener 
         */
        const onscroll = (el, listener) => {
            el.addEventListener('scroll', listener)
        }

        /**
         * Sidebar toggle
         */
        if (select('.toggle-sidebar-btn')) {
            on('click', '.toggle-sidebar-btn', function(e) {
            select('body').classList.toggle('toggle-sidebar')
            })
        }

    })();
</script>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"
integrity="sha384-oBqDVmMz4fnFO9gybVp+6eP23Q8uMGFcm5iD9GNGIa0WlH/eUcZOw7KHEd0P2vHg"
crossorigin="anonymous"></script>


</html>