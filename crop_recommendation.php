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

		<div class="container-fluid ">

			<div class="row">
				<div class="col-md-8 mx-auto text-center">
					<span class="badge badge-danger badge-pill mb-3">Recommendation</span>
				</div>
			</div>

			<div class="row row-content">
				<div class="col-md-12 mb-3">

					<div class="card text-white bg-gradient-success mb-3">
						<form role="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
							<div class="card-header">
								<span class=" text-info display-4"> Crop Recommendation </span>
								<span class="pull-right">
									<button type="submit" value="Recommend" name="Crop_Recommend" class="btn btn-warning btn-submit">SUBMIT</button>
								</span>

							</div>

							<div class="card-body text-dark">

								<table class="table table-striped table-hover table-bordered bg-gradient-white text-center display" id="myTable">

									<thead>
										<tr class="font-weight-bold text-default">
											<th>
												<center> Nitrogen</center>
											</th>
											<th>
												<center>Phosporous</center>
											</th>
											<th>
												<center>Potasioum</center>
											</th>
											<th>
												<center>Temparature</center>
											</th>
											<th>
												<center>Humidity</center>
											</th>
											<th>
												<center>PH</center>
											</th>
											<th>
												<center>Rainfall</center>
											</th>

										</tr>
									</thead>
									<tbody>
										<tr class="text-center">
											<td>
												<div class="form-group">
													<input type='number' name='n' placeholder="Nitrogen Eg:90" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='p' placeholder="Phosphorus Eg:42" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='k' placeholder="Pottasium Eg:43" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='t' step=0.01 placeholder="Temperature Eg:21" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='h' step=0.01 placeholder="Humidity Eg:82" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='ph' step=0.01 placeholder="PH Eg:6.5" required class="form-control">

												</div>
											</td>

											<td>
												<div class="form-group">
													<input type='number' name='r' step=0.01 placeholder="Rainfall Eg:203" required class="form-control">

												</div>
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
							if (isset($_POST['Crop_Recommend'])) {
								$n = trim($_POST['n'] ?? '');
								$p = trim($_POST['p'] ?? '');
								$k = trim($_POST['k'] ?? '');
								$t = trim($_POST['t'] ?? '');
								$h = trim($_POST['h'] ?? '');
								$ph = trim($_POST['ph'] ?? '');
								$r = trim($_POST['r'] ?? '');

								// Validation
								if (empty($n) || empty($p) || empty($k) || empty($t) || empty($h) || empty($ph) || empty($r)) {
									echo '<div class="alert alert-warning">Please fill in all fields.</div>';
								} else {
									echo "<h4>Recommended Crop:</h4>";

									$Jsonn = json_encode($n);
									$Jsonp = json_encode($p);
									$Jsonk = json_encode($k);
									$Jsont = json_encode($t);
									$Jsonh = json_encode($h);
									$Jsonph = json_encode($ph);
									$Jsonr = json_encode($r);

									$command = escapeshellcmd("venv/bin/python ML/crop_recommendation/recommend.py $Jsonn $Jsonp $Jsonk $Jsont $Jsonh $Jsonph $Jsonr ");
									$output = shell_exec($command);

									if ($output === null || empty(trim($output))) {
										echo '<div class="alert alert-danger">No recommendation available. Please check your inputs.</div>';
									} else {
										echo '<pre class="bg-light p-3 rounded">' . htmlspecialchars($output) . '</pre>';
									}

									$logged = log_prediction('crop_recommendation', ['n' => $n, 'p' => $p, 'k' => $k, 'temperature' => $t, 'humidity' => $h, 'ph' => $ph, 'rainfall' => $r], $output);
									if (!$logged) {
										echo '<p class="text-danger"><small>Note: Recommendation was made but logging failed.</small></p>';
									}
								}
							} else {
								echo '<p class="text-muted">Fill the form above and click "SUBMIT" to see recommendations.</p>';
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