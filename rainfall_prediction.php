<!DOCTYPE html>
<html>
<?php include('header.php');  ?>

<body class="bg-white" id="top">

	<?php include('nav.php');  ?>
	<?php include('prediction_logger.php'); ?>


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
		<!-- ======================================================================================================================================== -->

		<div class="container ">

			<div class="row">
				<div class="col-md-8 mx-auto text-center">
					<span class="badge badge-danger badge-pill mb-3">Prediction</span>
				</div>
			</div>

			<div class="row row-content">
				<div class="col-md-12 mb-3">

					<div class="card text-white bg-gradient-success mb-3">
						<form role="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
							<div class="card-header">
								<span class=" text-info display-4"> Rainfall Prediction </span>

							</div>

							<div class="card-body text-dark">

								<table class="table table-striped table-hover table-bordered bg-gradient-white text-center display" id="myTable">

									<thead>
										<tr class="font-weight-bold text-default">
											<th>
												<center>Region</center>
											</th>
											<th>
												<center>Month</center>
											</th>
											<th>
												<center>Prediction</center>
											</th>


										</tr>
									</thead>
									<tbody>
										<tr class="text-center">

											<td>
												<div class="form-group ">
													<select id="region-select" name="region" class="form-control" required>
														<option value="">Select Region</option>
													</select>
													<script language="javascript">
														print_region("region-select");
													</script>
												</div>
											</td>

											<td>
												<div class="form-group ">
													<select id="month-select" name="month" class="form-control" required>
														<option value="">Select Month</option>
													</select>
													<script language="javascript">
														print_months("month-select");
													</script>
												</div>
											</td>

											<td>
												<center>
													<div class="form-group ">
														<button type="submit" value="Yield" name="Rainfall_Predict" class="btn btn-success btn-submit">Predict</button>
													</div>

												</center>
											</td>
										</tr>
									</tbody>


								</table>
							</div>
						</form>
					</div>

					<div class="card text-white bg-gradient-success mb-3">
						<div class="card-header">
							<span class=" text-success display-4"> Result </span>
						</div>

						<div class="card-body text-dark">
							<?php
							if (isset($_POST['Rainfall_Predict'])) {

								$region = trim($_POST['region'] ?? '');
								$month = trim($_POST['month'] ?? '');

								// Validation
								if (empty($region) || empty($month)) {
									echo '<div class="alert alert-warning">Please select Region and Month.</div>';
								} else {
									echo "<h4>Predicted Rainfall for " . htmlspecialchars($region) . " in " . htmlspecialchars($month) . " (in mm):</h4>";

									$Jregion = json_encode($region);
									$Jmonth = json_encode($month);

									$command = escapeshellcmd("venv/bin/python ML/rainfall_prediction/rainfall_prediction.py $Jregion $Jmonth ");
									$output = shell_exec($command);

									if ($output === null || empty(trim($output))) {
										echo '<div class="alert alert-danger">No prediction available. Please check your inputs.</div>';
									} else {
										echo '<pre class="bg-light p-3 rounded">' . htmlspecialchars($output) . '</pre>';
									}

									$logged = log_prediction('rainfall_prediction', ['region' => $region, 'month' => $month], $output);
									if (!$logged) {
										echo '<p class="text-danger"><small>Note: Prediction was made but logging failed.</small></p>';
									}
								}
							} else {
								echo '<p class="text-muted">Fill the form above and click "Predict" to see results.</p>';
							}
							?>
						</div>
					</div>



				</div>
			</div>
		</div>

	</section>

	<?php require("footer.php"); ?>

</body>

</html>