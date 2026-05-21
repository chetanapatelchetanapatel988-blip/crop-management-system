<!DOCTYPE html>
<html>
<?php include('header.php');  ?>

<body class="bg-white" id="top">

    <?php include('nav.php');  ?>

    <section class="section section-shaped section-lg">
        <div class="shape shape-style-1 shape-primary">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-12 mx-auto text-center">
                    <span class="badge badge-info badge-pill mb-3">Prediction History</span>
                    <h2 class="mb-4">All Predictions & Recommendations</h2>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card text-white bg-gradient-success mb-3">
                        <div class="card-header">
                            <span class="text-success display-4">History</span>
                        </div>

                        <div class="card-body text-dark">
                            <?php
                            $csvFile = __DIR__ . '/data/predictions.csv';

                            if (!file_exists($csvFile)) {
                                echo '<p class="alert alert-warning">No predictions recorded yet.</p>';
                            } else {
                                $rows = array_map('str_getcsv', file($csvFile));
                                $header = array_shift($rows);
                            ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Timestamp</th>
                                                <th>Type</th>
                                                <th>Input</th>
                                                <th>Output</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($rows as $row) {
                                                if (count($row) >= 4) {
                                                    echo '<tr>';
                                                    echo '<td>' . htmlspecialchars($row[0]) . '</td>';
                                                    echo '<td><strong>' . htmlspecialchars($row[1]) . '</strong></td>';

                                                    // Parse input JSON
                                                    $input = json_decode($row[2], true);
                                                    echo '<td>';
                                                    if (is_array($input)) {
                                                        foreach ($input as $key => $value) {
                                                            echo htmlspecialchars($key) . ': ' . htmlspecialchars($value) . '<br>';
                                                        }
                                                    } else {
                                                        echo htmlspecialchars($row[2]);
                                                    }
                                                    echo '</td>';

                                                    // Show output
                                                    echo '<td>';
                                                    $output = htmlspecialchars($row[3]);
                                                    if (strlen($output) > 100) {
                                                        echo '<details><summary>Click to expand</summary>';
                                                        echo '<pre style="white-space: pre-wrap; word-wrap: break-word;">' . $output . '</pre>';
                                                        echo '</details>';
                                                    } else {
                                                        echo $output;
                                                    }
                                                    echo '</td>';
                                                    echo '</tr>';
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Export Data</h5>
                            <p>Download the complete prediction history:</p>
                            <a href="data/predictions.csv" class="btn btn-primary" download>Download CSV</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php require("footer.php"); ?>

</body>

</html>