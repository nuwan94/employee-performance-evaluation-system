<?php

require_once('./common/db_connection.php');
$title = "Login";
require_once('./common/header.php');

if (isset($_POST['login'])) {

    $emp_id = mysqli_real_escape_string($conn, $_POST['empId']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (empty($emp_id) || empty($password)) {
        $error = 'Employee ID or Password cannot be empty.';
    } else {

        $login_query = mysqli_query($conn, "SELECT * FROM `login` AS `L`, `employee` AS `E` WHERE `E`.`emp_id`='$emp_id' AND `L`.`emp_id`='$emp_id' AND `L`.`password`='$password'");
        $row = mysqli_fetch_assoc($login_query);
        $count = mysqli_num_rows($login_query);

        if ($count == 1) {
            if ($row['enabled'] == 0) {
                $error = 'Sorry! Your account is disabled upon resignation.';
            } else {

                $_SESSION['user'] = array(
                    'no' => $row['no'],
                    'empId' => $row['emp_id'],
                    'role' => $row['role'],
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'name_with_initials' => $row['name_with_initials'],
                    'email' => $row['email'],
                    'contact_no' => $row['contact_no'],
                    'dob' => $row['dob'],
                    'address' => $row['address'],
                    'department' => $row['department'],
                    'job_title' => $row['job_title'],
                    'epf_no' => $row['epf_no'],
                    'password' => $row['password']
                );

                $role = $_SESSION['user']['role'];
                switch ($role) {
                    case 1:
                        header('location:home.php');
                        break;
                    case 2:
                        header('location:dh/');
                        break;
                    case 3:
                        header('location:hr/');
                        break;
                    case 4:
                        header('location:tm/');
                        break;
                    default:
                        break;
                }
            }
        } else {
            $error = 'Wrong credentials or User not found.';
        }
    }
} else if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    switch ($role) {
        case 1:
            header('location:home.php');
            break;
        case 2:
            header('location:dh/');
            break;
        case 3:
            header('location:hr/');
            break;
        case 4:
            header('location:tm/');
            break;
        default:
            break;
    }
}
?>

<body class="d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row text-center">
            <div class="col">
                <a class="d-block" href="/">
                    <img src="/assets/img/logo.jpg" width="150px" alt="logo" />
                </a>
                <h1 style="font-weight: bold;margin: 30px 0;">Employee Performance Evaluation System</h1>
                <h2 style="margin: 20px 0;">Welcome</h2>
                <form style="width: 500px;margin: 50px auto;" method="POST" action="">
                    <div class="form-row">
                        <?php if (isset($error)) {
                            echo '<div class="col alert alert-danger">' . $error . '</div>';
                        }
                        ?>
                    </div>
                    <div class="form-row">
                        <div class="col-3 text-left">
                            <label class="col-form-label">Employee ID</label>
                        </div>
                        <div class="col">
                            <input class="form-control" type="text" name="empId">
                        </div>
                    </div>
                    <div class="form-row" style="margin-top: 15px;">
                        <div class="col-3 text-left">
                            <label class="col-form-label">Password</label>
                        </div>
                        <div class="col">
                            <input class="form-control" type="password" name="password">
                        </div>
                    </div>
                    <button class="btn btn-success btn-block mt-4" type="submit" name="login" role="button">Login</button>
                </form>
            </div>
        </div>
    </div>

    <?php

    require_once('./common/footer.php');

    ?>

</body>

</html>