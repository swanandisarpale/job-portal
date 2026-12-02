<?php

require 'db.php';

session_start();

date_default_timezone_set("Asia/Kolkata");


/* =====================================================
   LOGIN CHECK
===================================================== */

if(!isset($_SESSION['login_user']))
{
    header("location: login.php");
    exit();
}


$logger = $_SESSION['login_user'];

$message = "";
$error = "";


/* =====================================================
   DELETE USER
===================================================== */

if(isset($_GET['delete']))
{
    $id = intval($_GET['delete']);

    // Prevent deleting the currently logged-in user
    $delete_result = mysqli_query(
        $conn,
        "SELECT email FROM users WHERE id='$id'"
    );

    if($delete_result && mysqli_num_rows($delete_result) > 0)
    {
        $delete_user = mysqli_fetch_assoc($delete_result);

        if($delete_user['email'] == $logger)
        {
            $error = "You cannot delete your own account.";
        }
        else
        {
            $delete_query = mysqli_query(
                $conn,
                "DELETE FROM users WHERE id='$id'"
            );

            if($delete_query)
            {
                header("Location: users.php?msg=deleted");
                exit();
            }
            else
            {
                $error = "Unable to delete user.";
            }
        }
    }
}


/* =====================================================
   ACTIVE / INACTIVE
===================================================== */

if(isset($_GET['status']) && isset($_GET['id']))
{
    $id = intval($_GET['id']);

    $new_status = mysqli_real_escape_string(
        $conn,
        $_GET['status']
    );

    if($new_status == "Active" || $new_status == "Inactive")
    {
        $status_query = mysqli_query(
            $conn,
            "UPDATE users
             SET status='$new_status'
             WHERE id='$id'"
        );

        if($status_query)
        {
            header("Location: users.php?msg=status");
            exit();
        }
        else
        {
            $error = "Unable to update status.";
        }
    }
}


/* =====================================================
   EDIT USER
===================================================== */

if(isset($_POST['update_user']))
{
    $id = intval($_POST['id']);

    $name = mysqli_real_escape_string(
        $conn,
        trim($_POST['name'])
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'])
    );

    $phone = mysqli_real_escape_string(
        $conn,
        trim($_POST['phone'])
    );

    $role = mysqli_real_escape_string(
        $conn,
        $_POST['role']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );


    if($name == "" || $email == "")
    {
        $error = "Name and Email are required.";
    }
    else
    {
        $update_query = mysqli_query(
            $conn,
            "UPDATE users
             SET
                name='$name',
                email='$email',
                phone='$phone',
                role='$role',
                status='$status'
             WHERE id='$id'"
        );


        if($update_query)
        {
            header("Location: users.php?msg=updated");
            exit();
        }
        else
        {
            $error = "Unable to update user. Email may already exist.";
        }
    }
}


/* =====================================================
   ADD USER
===================================================== */

if(isset($_POST['add_user']))
{
    $name = mysqli_real_escape_string(
        $conn,
        trim($_POST['name'])
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'])
    );

    $phone = mysqli_real_escape_string(
        $conn,
        trim($_POST['phone'])
    );

    $password = mysqli_real_escape_string(
        $conn,
        trim($_POST['password'])
    );

    $role = mysqli_real_escape_string(
        $conn,
        $_POST['role']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );


    if($name == "" || $email == "" || $password == "")
    {
        $error = "Name, Email and Password are required.";
    }
    else
    {
        // Check whether email already exists
        $check = mysqli_query(
            $conn,
            "SELECT id
             FROM users
             WHERE email='$email'"
        );


        if(mysqli_num_rows($check) > 0)
        {
            $error = "This email already exists.";
        }
        else
        {
            $ts = date("Y-m-d H:i:s");


            $insert_query = mysqli_query(
                $conn,
                "INSERT INTO users
                (
                    name,
                    email,
                    phone,
                    password,
                    role,
                    status,
                    created_at
                )
                VALUES
                (
                    '$name',
                    '$email',
                    '$phone',
                    '$password',
                    '$role',
                    '$status',
                    '$ts'
                )"
            );


            if($insert_query)
            {
                header("Location: users.php?msg=added");
                exit();
            }
            else
            {
                $error = "Unable to add user.";
            }
        }
    }
}


/* =====================================================
   SUCCESS MESSAGES
===================================================== */

if(isset($_GET['msg']))
{
    if($_GET['msg'] == "added")
    {
        $message = "User added successfully.";
    }

    if($_GET['msg'] == "updated")
    {
        $message = "User updated successfully.";
    }

    if($_GET['msg'] == "deleted")
    {
        $message = "User deleted successfully.";
    }

    if($_GET['msg'] == "status")
    {
        $message = "User status updated successfully.";
    }
}


/* =====================================================
   GET USER FOR EDIT
===================================================== */

$edit_user = null;

if(isset($_GET['edit']))
{
    $edit_id = intval($_GET['edit']);

    $edit_result = mysqli_query(
        $conn,
        "SELECT *
         FROM users
         WHERE id='$edit_id'"
    );

    if($edit_result && mysqli_num_rows($edit_result) > 0)
    {
        $edit_user = mysqli_fetch_assoc($edit_result);
    }
}

?>


<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

    <meta charset="utf-8" />

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0" />

    <title>Users - Job Portal</title>


    <!-- BOOTSTRAP -->

    <link href="assets/css/bootstrap.css"
          rel="stylesheet" />


    <!-- FONT AWESOME -->

    <link href="assets/css/font-awesome.css"
          rel="stylesheet" />


    <!-- CUSTOM CSS -->

    <link href="assets/css/custom.css"
          rel="stylesheet" />


    <link href="http://fonts.googleapis.com/css?family=Open+Sans"
          rel="stylesheet"
          type="text/css" />


    <style>

        .page-title
        {
            margin-bottom: 5px;
        }


        .form-panel
        {
            margin-bottom: 25px;
        }


        .table th
        {
            vertical-align: middle !important;
        }


        .table td
        {
            vertical-align: middle !important;
        }


        .action-btn
        {
            min-width: 75px;
            margin: 2px;
        }


        .status-btn
        {
            min-width: 90px;
        }


        .role-label
        {
            min-width: 80px;
            display: inline-block;
            text-align: center;
        }


        .active-label
        {
            min-width: 75px;
            display: inline-block;
            text-align: center;
        }

    </style>

</head>


<body>


<div id="wrapper">


    <!-- =====================================================
         SAME SIDEBAR / NAVBAR
    ====================================================== -->

    <?php include 'menu.php'; ?>


    <!-- =====================================================
         PAGE WRAPPER
    ====================================================== -->

    <div id="page-wrapper">

        <div id="page-inner">


            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="row">

                <div class="col-md-12">

                    <h2 class="page-title">
                        <i class="fa fa-users"></i>
                        Users
                    </h2>

                    <h5>
                        Manage Admin, Company and Candidate users.
                    </h5>

                </div>

            </div>


            <hr />


            <!-- =====================================================
                 SUCCESS MESSAGE
            ====================================================== -->

            <?php if($message != "") { ?>

                <div class="alert alert-success">

                    <i class="fa fa-check"></i>

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php } ?>


            <!-- =====================================================
                 ERROR MESSAGE
            ====================================================== -->

            <?php if($error != "") { ?>

                <div class="alert alert-danger">

                    <i class="fa fa-warning"></i>

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <!-- =====================================================
                 ADD / EDIT USER FORM
            ====================================================== -->

            <div class="panel panel-default form-panel">


                <div class="panel-heading">

                    <?php if($edit_user) { ?>

                        <i class="fa fa-edit"></i>
                        Edit User

                    <?php } else { ?>

                        <i class="fa fa-user-plus"></i>
                        Add New User

                    <?php } ?>

                </div>


                <div class="panel-body">


                    <form method="POST"
                          action="users.php">


                        <?php if($edit_user) { ?>

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $edit_user['id']; ?>" />

                        <?php } ?>


                        <div class="row">


                            <!-- NAME -->

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Name <span style="color:red">*</span>
                                    </label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Enter user name"
                                           required
                                           value="<?php
                                           if($edit_user)
                                           {
                                               echo htmlspecialchars(
                                                   $edit_user['name']
                                               );
                                           }
                                           ?>" />

                                </div>

                            </div>


                            <!-- EMAIL -->

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Email <span style="color:red">*</span>
                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           placeholder="Enter email address"
                                           required
                                           value="<?php
                                           if($edit_user)
                                           {
                                               echo htmlspecialchars(
                                                   $edit_user['email']
                                               );
                                           }
                                           ?>" />

                                </div>

                            </div>


                        </div>


                        <div class="row">


                            <!-- PHONE -->

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label>
                                        Phone
                                    </label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           placeholder="Enter phone number"
                                           value="<?php
                                           if($edit_user)
                                           {
                                               echo htmlspecialchars(
                                                   $edit_user['phone']
                                               );
                                           }
                                           ?>" />

                                </div>

                            </div>


                            <!-- PASSWORD -->

                            <?php if(!$edit_user) { ?>

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                            Password
                                            <span style="color:red">*</span>
                                        </label>

                                        <input type="password"
                                               name="password"
                                               class="form-control"
                                               placeholder="Enter password"
                                               required />

                                    </div>

                                </div>

                            <?php } ?>


                            <!-- ROLE -->

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label>
                                        Role
                                    </label>

                                    <select name="role"
                                            class="form-control"
                                            required>

                                        <option value="Admin"
                                            <?php
                                            if(
                                                $edit_user &&
                                                $edit_user['role']=="Admin"
                                            )
                                            {
                                                echo "selected";
                                            }
                                            ?>>
                                            Admin
                                        </option>

                                        <option value="Company"
                                            <?php
                                            if(
                                                $edit_user &&
                                                $edit_user['role']=="Company"
                                            )
                                            {
                                                echo "selected";
                                            }
                                            ?>>
                                            Company
                                        </option>

                                        <option value="Candidate"
                                            <?php
                                            if(
                                                !$edit_user ||
                                                $edit_user['role']=="Candidate"
                                            )
                                            {
                                                echo "selected";
                                            }
                                            ?>>
                                            Candidate
                                        </option>

                                    </select>

                                </div>

                            </div>


                        </div>


                        <div class="row">


                            <!-- STATUS -->

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label>
                                        Status
                                    </label>

                                    <select name="status"
                                            class="form-control"
                                            required>

                                        <option value="Active"
                                            <?php
                                            if(
                                                !$edit_user ||
                                                $edit_user['status']=="Active"
                                            )
                                            {
                                                echo "selected";
                                            }
                                            ?>>
                                            Active
                                        </option>

                                        <option value="Inactive"
                                            <?php
                                            if(
                                                $edit_user &&
                                                $edit_user['status']=="Inactive"
                                            )
                                            {
                                                echo "selected";
                                            }
                                            ?>>
                                            Inactive
                                        </option>

                                    </select>

                                </div>

                            </div>


                        </div>


                        <!-- BUTTONS -->

                        <div class="form-group">


                            <?php if($edit_user) { ?>

                                <button type="submit"
                                        name="update_user"
                                        class="btn btn-primary">

                                    <i class="fa fa-save"></i>
                                    Update User

                                </button>


                                <a href="users.php"
                                   class="btn btn-default">

                                    <i class="fa fa-refresh"></i>
                                    Cancel

                                </a>

                            <?php } else { ?>

                                <button type="submit"
                                        name="add_user"
                                        class="btn btn-success">

                                    <i class="fa fa-plus"></i>
                                    Add User

                                </button>

                                <button type="reset"
                                        class="btn btn-default">

                                    <i class="fa fa-refresh"></i>
                                    Reset

                                </button>

                            <?php } ?>


                        </div>


                    </form>

                </div>

            </div>


            <!-- =====================================================
                 USERS TABLE
            ====================================================== -->

            <div class="panel panel-default">


                <div class="panel-heading">

                    <i class="fa fa-table"></i>

                    All Users

                </div>


                <div class="panel-body">


                    <div class="table-responsive">


                        <table class="table table-striped
                                      table-bordered
                                      table-hover">


                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Name</th>

                                    <th>Email</th>

                                    <th>Phone</th>

                                    <th>Role</th>

                                    <th>Status</th>

                                    <th>Created</th>

                                    <th>Action</th>

                                </tr>

                            </thead>


                            <tbody>


                            <?php


                            $users_result = mysqli_query(
                                $conn,
                                "SELECT *
                                 FROM users
                                 ORDER BY id DESC"
                            );


                            if(
                                $users_result &&
                                mysqli_num_rows($users_result) > 0
                            )
                            {

                                while(
                                    $row =
                                    mysqli_fetch_assoc($users_result)
                                )
                                {

                            ?>


                                <tr>


                                    <!-- ID -->

                                    <td>
                                        <?php
                                        echo $row['id'];
                                        ?>
                                    </td>


                                    <!-- NAME -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['name']
                                        );
                                        ?>
                                    </td>


                                    <!-- EMAIL -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['email']
                                        );
                                        ?>
                                    </td>


                                    <!-- PHONE -->

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['phone']
                                        );
                                        ?>
                                    </td>


                                    <!-- ROLE -->

                                    <td>

                                        <?php

                                        if($row['role']=="Admin")
                                        {
                                            echo '<span class="label label-danger role-label">
                                                  Admin
                                                  </span>';
                                        }
                                        elseif($row['role']=="Company")
                                        {
                                            echo '<span class="label label-primary role-label">
                                                  Company
                                                  </span>';
                                        }
                                        else
                                        {
                                            echo '<span class="label label-info role-label">
                                                  Candidate
                                                  </span>';
                                        }

                                        ?>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        if($row['status']=="Active")
                                        {

                                        ?>

                                            <a href="users.php?id=<?php echo $row['id']; ?>&status=Inactive"
                                               class="label label-success active-label"
                                               onclick="return confirm('Make this user Inactive?');">

                                                Active

                                            </a>

                                        <?php

                                        }
                                        else
                                        {

                                        ?>

                                            <a href="users.php?id=<?php echo $row['id']; ?>&status=Active"
                                               class="label label-default active-label"
                                               onclick="return confirm('Make this user Active?');">

                                                Inactive

                                            </a>

                                        <?php

                                        }

                                        ?>

                                    </td>


                                    <!-- CREATED -->

                                    <td>

                                        <?php

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $row['created_at']
                                            )
                                        );

                                        ?>

                                    </td>


                                    <!-- ACTION -->

                                    <td>


                                        <!-- EDIT -->

                                        <a href="users.php?edit=<?php echo $row['id']; ?>"
                                           class="btn btn-primary btn-sm action-btn">

                                            <i class="fa fa-edit"></i>
                                            Edit

                                        </a>


                                        <!-- DELETE -->

                                        <?php

                                        if($row['email'] != $logger)
                                        {

                                        ?>

                                            <a href="users.php?delete=<?php echo $row['id']; ?>"
                                               class="btn btn-danger btn-sm action-btn"
                                               onclick="return confirm('Are you sure you want to delete this user?');">

                                                <i class="fa fa-trash"></i>
                                                Delete

                                            </a>

                                        <?php

                                        }
                                        else
                                        {

                                        ?>

                                            <button class="btn btn-default btn-sm action-btn"
                                                    disabled>

                                                <i class="fa fa-lock"></i>
                                                Current

                                            </button>

                                        <?php

                                        }


                                        ?>


                                    </td>


                                </tr>


                            <?php

                                }

                            }
                            else

                            {

                            ?>


                                <tr>

                                    <td colspan="8"
                                        class="text-center">

                                        No users found.

                                    </td>

                                </tr>


                            <?php

                            }


                            ?>


                            </tbody>


                        </table>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script src="assets/js/jquery-1.10.2.js"></script>

<script src="assets/js/bootstrap.min.js"></script>

<script src="assets/js/jquery.metisMenu.js"></script>

<script src="assets/js/custom.js"></script>


</body>

</html>