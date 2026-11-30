<?php

include "db.php";

session_start();

date_default_timezone_set("Asia/Kolkata");


/* =====================================================
   TOTAL COUNTS
===================================================== */

$company_count = 0;
$candidate_count = 0;
$job_count = 0;
$application_count = 0;


/* Companies */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM company"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $company_count = $row['total'];
}


/* Candidates */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM candidate"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $candidate_count = $row['total'];
}


/* Jobs */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM job"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $job_count = $row['total'];
}


/* Applications */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM application"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $application_count = $row['total'];
}


/* =====================================================
   APPLICATION STATUS
===================================================== */

$pending = 0;
$approved = 0;
$rejected = 0;


$result = mysqli_query(
    $conn,
    "SELECT status, COUNT(*) AS total
     FROM application
     GROUP BY status"
);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $status = strtolower($row['status']);

        if ($status == "pending") {

            $pending = $row['total'];

        } elseif ($status == "approved" || $status == "selected") {

            $approved += $row['total'];

        } elseif ($status == "rejected") {

            $rejected = $row['total'];
        }
    }
}


/* =====================================================
   JOB CATEGORY REPORT
===================================================== */

$category_result = mysqli_query(
    $conn,
    "SELECT category, COUNT(*) AS total
     FROM job
     GROUP BY category
     ORDER BY total DESC"
);


/* =====================================================
   RECENT APPLICATIONS
===================================================== */

$application_result = mysqli_query(
    $conn,
    "SELECT
        application.*,
        candidate.full_name AS candidate_name,
        job.job_title AS job_title,
        company.name AS company_name

     FROM application

     LEFT JOIN candidate
        ON application.candidate_id = candidate.id

     LEFT JOIN job
        ON application.job_id = job.id

     LEFT JOIN company
        ON job.company_id = company.id

     ORDER BY application.id DESC

     LIMIT 10"
);

?>


<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Job Portal Reports</title>


    <!-- BOOTSTRAP -->

    <link href="assets/css/bootstrap.css"
          rel="stylesheet">


    <!-- FONT AWESOME -->

    <link href="assets/css/font-awesome.css"
          rel="stylesheet">


    <!-- CUSTOM CSS -->

    <link href="assets/css/custom.css"
          rel="stylesheet">


   <link rel="stylesheet" href="report.css">
</head>


<body>


<div id="wrapper">


    <!-- =====================================================
         COMMON MENU
    ===================================================== -->

    <?php include "menu.php"; ?>


    <!-- =====================================================
         PAGE WRAPPER
    ===================================================== -->

    <div id="page-wrapper">

        <div id="page-inner">


            <!-- =================================================
                 TITLE
            ================================================= -->

            <div class="row">

                <div class="col-md-8">

                    <h2 class="report-title">

                        <i class="fa fa-bar-chart-o"></i>

                        Reports

                    </h2>

                </div>


                <div class="col-md-4 text-right">

                    <button
                        onclick="window.print();"
                        class="btn btn-primary print-button">

                        <i class="fa fa-print"></i>

                        Print Report

                    </button>

                </div>

            </div>


            <hr>



            <!-- =================================================
                 SUMMARY
            ================================================= -->

            <div class="row">


                <!-- COMPANIES -->

                <div class="col-md-3 col-sm-6">

                    <div class="report-box company-box">

                        <i class="fa fa-building report-icon"></i>

                        <p>Total Companies</p>

                        <h2>
                            <?php echo $company_count; ?>
                        </h2>

                    </div>

                </div>



                <!-- CANDIDATES -->

                <div class="col-md-3 col-sm-6">

                    <div class="report-box candidate-box">

                        <i class="fa fa-users report-icon"></i>

                        <p>Total Candidates</p>

                        <h2>
                            <?php echo $candidate_count; ?>
                        </h2>

                    </div>

                </div>



                <!-- JOBS -->

                <div class="col-md-3 col-sm-6">

                    <div class="report-box job-box">

                        <i class="fa fa-briefcase report-icon"></i>

                        <p>Total Jobs</p>

                        <h2>
                            <?php echo $job_count; ?>
                        </h2>

                    </div>

                </div>



                <!-- APPLICATIONS -->

                <div class="col-md-3 col-sm-6">

                    <div class="report-box application-box">

                        <i class="fa fa-file-text report-icon"></i>

                        <p>Total Applications</p>

                        <h2>
                            <?php echo $application_count; ?>
                        </h2>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 APPLICATION STATUS
            ================================================= -->

            <div class="row">


                <div class="col-md-12">


                    <div class="panel panel-default report-panel">


                        <div class="panel-heading">

                            <i class="fa fa-pie-chart"></i>

                            Application Status

                        </div>


                        <div class="panel-body">


                            <div class="row">


                                <!-- PENDING -->

                                <div class="col-md-4">

                                    <div class="status-box">

                                        <span class="status-number pending-number">

                                            <?php echo $pending; ?>

                                        </span>

                                        <strong>
                                            Pending Applications
                                        </strong>

                                    </div>

                                </div>



                                <!-- APPROVED -->

                                <div class="col-md-4">

                                    <div class="status-box">

                                        <span class="status-number approved-number">

                                            <?php echo $approved; ?>

                                        </span>

                                        <strong>
                                            Selected / Approved
                                        </strong>

                                    </div>

                                </div>



                                <!-- REJECTED -->

                                <div class="col-md-4">

                                    <div class="status-box">

                                        <span class="status-number rejected-number">

                                            <?php echo $rejected; ?>

                                        </span>

                                        <strong>
                                            Rejected Applications
                                        </strong>

                                    </div>

                                </div>


                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 JOB CATEGORY REPORT
            ================================================= -->

            <div class="row">


                <div class="col-md-5">


                    <div class="panel panel-default report-panel">


                        <div class="panel-heading">

                            <i class="fa fa-folder"></i>

                            Jobs by Category

                        </div>


                        <div class="panel-body">


                            <table class="table table-bordered table-striped">


                                <thead>

                                    <tr>

                                        <th>
                                            Category
                                        </th>

                                        <th style="width:100px;">
                                            Jobs
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php

                                if (
                                    $category_result &&
                                    mysqli_num_rows($category_result) > 0
                                ) {

                                    while (
                                        $row =
                                        mysqli_fetch_assoc(
                                            $category_result
                                        )
                                    ) {

                                ?>


                                    <tr>

                                        <td>

                                            <?php

                                            echo htmlspecialchars(
                                                $row['category']
                                            );

                                            ?>

                                        </td>


                                        <td class="text-center">

                                            <?php

                                            echo $row['total'];

                                            ?>

                                        </td>

                                    </tr>


                                <?php

                                    }

                                } else {

                                ?>


                                    <tr>

                                        <td colspan="2"
                                            class="text-center">

                                            No job categories found.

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



                <!-- =================================================
                     RECENT APPLICATIONS
                ================================================= -->

                <div class="col-md-7">


                    <div class="panel panel-default report-panel">


                        <div class="panel-heading">

                            <i class="fa fa-file-text"></i>

                            Recent Applications

                        </div>


                        <div class="panel-body">


                            <div class="table-responsive">


                                <table class="table table-bordered table-striped">


                                    <thead>

                                        <tr>

                                            <th>
                                                Candidate
                                            </th>

                                            <th>
                                                Job
                                            </th>

                                            <th>
                                                Company
                                            </th>

                                            <th>
                                                Status
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>


                                    <?php

                                    if (
                                        $application_result &&
                                        mysqli_num_rows(
                                            $application_result
                                        ) > 0
                                    ) {


                                        while (
                                            $row =
                                            mysqli_fetch_assoc(
                                                $application_result
                                            )
                                        ) {

                                    ?>


                                        <tr>


                                            <td>

                                                <?php

                                                echo htmlspecialchars(
                                                    $row['candidate_name']
                                                );

                                                ?>

                                            </td>


                                            <td>

                                                <?php

                                                echo htmlspecialchars(
                                                    $row['job_title']
                                                );

                                                ?>

                                            </td>


                                            <td>

                                                <?php

                                                echo htmlspecialchars(
                                                    $row['company_name']
                                                );

                                                ?>

                                            </td>


                                            <td>


                                                <?php

                                                $status =
                                                    $row['status'];


                                                if (
                                                    strtolower($status)
                                                    == "pending"
                                                ) {

                                                    echo '<span class="label label-warning">'
                                                       . htmlspecialchars($status)
                                                       . '</span>';

                                                } elseif (
                                                    strtolower($status)
                                                    == "rejected"
                                                ) {

                                                    echo '<span class="label label-danger">'
                                                       . htmlspecialchars($status)
                                                       . '</span>';

                                                } else {

                                                    echo '<span class="label label-success">'
                                                       . htmlspecialchars($status)
                                                       . '</span>';
                                                }

                                                ?>


                                            </td>


                                        </tr>


                                    <?php

                                        }

                                    } else {

                                    ?>


                                        <tr>

                                            <td colspan="4"
                                                class="text-center">

                                                No applications found.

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



            <!-- =================================================
                 REPORT INFORMATION
            ================================================= -->

            <div class="row">


                <div class="col-md-12">


                    <div class="panel panel-default">


                        <div class="panel-heading">

                            <i class="fa fa-info-circle"></i>

                            Report Information

                        </div>


                        <div class="panel-body">


                            <p>

                                <strong>Report Generated:</strong>

                                <?php

                                echo date(
                                    "d M Y, h:i A"
                                );

                                ?>

                            </p>


                            <p>

                                This report provides a summary of
                                companies, candidates, jobs and
                                applications available in the Job Portal.

                            </p>


                        </div>

                    </div>

                </div>

            </div>


        </div>

    </div>


</div>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="assets/js/jquery-1.10.2.js"></script>

<script src="assets/js/bootstrap.min.js"></script>

<script src="assets/js/jquery.metisMenu.js"></script>

<script src="assets/js/custom.js"></script>


</body>

</html>