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
						<div class="card-header">
							<span class=" text-success display-4"> Crop Prediction </span>
						</div>

						<div class="card-body text-dark">
							<form role="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

								<table class="table table-striped table-hover table-bordered bg-gradient-white text-center display" id="myTable">

									<thead>
										<tr class="font-weight-bold text-default">
											<th>
												<center> State</center>
											</th>
											<th>
												<center>District</center>
											</th>
											<th>
												<center>Season</center>
											</th>
											<th>
												<center>Prediction</center>
											</th>

										</tr>
									</thead>
									<tbody>
										<tr class="text-center">

											<td>
												<div class="form-group">
													<select onchange="print_city('state', this.selectedIndex);" id="sts" name="stt" class="form-control" required></select>
													<script language="javascript">
														print_state("sts");
													</script>

												</div>
											</td>

											<td>
												<div class="form-group ">
													<select id="state" name="district" class="form-control" required>
														<option value="">Select District</option>
													</select>
												</div>
											</td>

											<td>
												<div class="form-group ">

													<select name="Season" class="form-control">
														<option value="">Select Season ...</option>
														<option name="Kharif" value="Kharif">Kharif</option>
														<option name="Whole Year" value="Whole Year">Whole Year</option>
														<option name="Autumn" value="Autumn">Autumn</option>
														<option name="Rabi" value="Rabi">Rabi</option>
														<option name="Summer" value="Summer">Summer</option>
														<option name="Winter" value="Winter">Winter</option>

													</select>
												</div>

											</td>

											<td>
												<center>
													<div class="form-group ">
														<button type="submit" name="Crop_Predict" class="btn btn-success btn-submit">Predict</button>
													</div>

												</center>
											</td>

										</tr>
									</tbody>
								</table>
							</form>
						</div>
					</div>



					<div class="card text-white bg-gradient-success mb-3">
						<div class="card-header">
							<span class=" text-success display-4"> Result </span>
						</div>

						<div class="card-body text-dark">
							<?php
							if (isset($_POST['Crop_Predict'])) {
								$state = trim($_POST['stt'] ?? '');
								$district = trim($_POST['district'] ?? '');
								$season = trim($_POST['Season'] ?? '');

								// Validation
								if (empty($state) || empty($district) || empty($season)) {
									echo '<div class="alert alert-warning">Please select State, District, and Season.</div>';
								} else {
									echo "<h4>Crops grown in " . htmlspecialchars($district) . " during the " . htmlspecialchars($season) . " season are:</h4>";

									$JsonState = json_encode($state);
									$JsonDistrict = json_encode($district);
									$JsonSeason = json_encode($season);

									$command = escapeshellcmd("venv/bin/python ML/crop_prediction/ZDecision_Tree_Model_Call.py $JsonState $JsonDistrict $JsonSeason");
									$output = shell_exec($command);

									if ($output === null || empty(trim($output))) {
										echo '<div class="alert alert-danger">No crops found. Please check your inputs.</div>';
									} else {
										echo '<pre class="bg-light p-3 rounded">' . htmlspecialchars($output) . '</pre>';
									}

									$logged = log_prediction('crop_prediction', ['state' => $state, 'district' => $district, 'season' => $season], $output);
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