<?php


include('header.php');
include('functions.php');

$getID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$getID || $getID < 1) { http_response_code(400); exit('Invalid user identifier.'); }

// output any connection error
if ($mysqli->connect_error) {
	error_log('E-billing database connection failed: ' . $mysqli->connect_error);
		http_response_code(503);
		exit('Service temporarily unavailable.');
}

$stmt = $mysqli->prepare('SELECT name, username, email, phone FROM users WHERE id = ?');
$stmt->bind_param('i', $getID);
$stmt->execute();
$result = $stmt->get_result();

// mysqli select query
if($result) {
	while ($row = mysqli_fetch_assoc($result)) {
		$name = $row['name']; // name
		$username = $row['username']; // username
		$email = $row['email']; // email address
		$phone = $row['phone']; // phone number
		$password = $row['password']; // password
	}
}

/* close connection */
if (isset($stmt)) { $stmt->close(); }
$mysqli->close();

?>

<h1>Edit User</h1>
<hr>

<div id="response" class="alert alert-success" style="display:none;">
	<a href="#" class="close" data-dismiss="alert">&times;</a>
	<div class="message"></div>
</div>
						
<div class="row">
	<div class="col-xs-12">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h4>Editing User (<?php echo e((string)($getID ?? '')); ?>)</h4>
			</div>
			<div class="panel-body form-group form-group-sm">
				<form method="post" id="update_user">
					<input type="hidden" name="action" value="update_user">
					<input type="hidden" name="id" value="<?php echo e((string)($getID ?? '')); ?>">

					<div class="row">
						<div class="col-xs-4">
							<input type="text" class="form-control margin-bottom required" name="name" placeholder="Name" value="<?php echo e((string)($name ?? '')); ?>">
						</div>
						<div class="col-xs-4">
							<input type="text" class="form-control margin-bottom required" name="username" placeholder="Enter username" value="<?php echo e((string)($username ?? '')); ?>">
						</div>
						<div class="col-xs-4">
							<input type="text" class="form-control margin-bottom required" name="email" placeholder="Enter user's email address" value="<?php echo e((string)($email ?? '')); ?>">
						</div>
					</div>
					<div class="row">
						<div class="col-xs-4">
							<input type="text" class="form-control" name="phone" placeholder="Enter user's phone number" value="<?php echo e((string)($phone ?? '')); ?>">
						</div>
						<div class="col-xs-4">
							<input type="password" class="form-control required" name="password" id="password" placeholder="Enter user's new password, if left empty it won't change.">
						</div>
					</div>
					<div class="row">
						<div class="col-xs-12 margin-top btn-group">
							<input type="submit" id="action_update_user" class="btn btn-success float-right" value="Edit user" data-loading-text="Editing...">
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
<div>

<?php
	include('footer.php');
?>