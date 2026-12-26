<!DOCTYPE html>
<html>
<head>
    <title>Course Report</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: "Segoe UI", sans-serif;
        }

        .report-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: auto;
        }

        .report-title {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 5px;
        }

        .report-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 20px;
        }

        table {
            font-size: 17px;
        }

        th {
            background: #0d6efd;
            color: white;
            text-align: center;
            vertical-align: middle;
        }

        td {
            text-align: center;
            vertical-align: middle;
            font-weight: 500;
        }

        .print-btn {
            text-align: center;
            margin-bottom: 20px;
        }

        /* PRINT SETTINGS */
        @media print {
            .print-btn {
                display: none;
            }

            body {
                background: white;
            }

            .report-box {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- PRINT BUTTON -->
    <div class="print-btn">
        <button onclick="window.print()" class="btn btn-success px-4">
            🖨 Print Report
        </button>
    </div>

    <!-- REPORT BOX -->
    <div class="report-box">

        <div class="report-title">📘 Course Report</div>
        <div class="report-subtitle">List of All Available Courses</div>

        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th width="20%">ID</th>
                    <th width="80%">Course Name</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= $c['course_name'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">No Courses Found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
