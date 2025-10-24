<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<?php 
	/*=====================================
	=            Users                    =
	=====================================*/
	?>
	<?php if ($page == "users"): ?>
		<?php if (isset($viewItem) && !empty($viewItem)): ?>
		<section>
			<div class="container" id="my-pastes">
				<div class="row">
					<div class="col-6 table-responsive">
						<table class="table table-hover text-nowrap">
							<thead>
								<tr>
									<th scope="col">Info</th>
									<th scope="col">Data</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th>Role</th>
									<td><?php echo $viewItem["role"]; ?></td>
								</tr>
								<tr>
									<th>Token</th>
									<td><?php echo $viewItem["token"]; ?></td>
								</tr>
								<tr>
									<th>Ip</th>
									<td><?php echo $viewItem["ip"]; ?></td>
								</tr>
								<tr>
									<th>Date</th>
									<td><?php echo $viewItem["date"]; ?></td>
								</tr>
								<tr>
									<th>Status</th>
									<td>
										<?php 
										switch ($viewItem["status"]) 
										{
											case '0':
											echo '<span class="badge bg-primary">Unverified</span>';
											break;
											case '1':
											echo '<span class="badge bg-success">Active</span>';
											break;
											case '2':
											echo '<span class="badge bg-danger">Inactive</span>';
											break;

											default:
											echo '<span class="badge bg-success">Active</span>';
											break;
										}
										?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-3">
						<img src="<?php echo $urlWeb . "/vistas/img/profile/" .  $viewItem["image"]; ?>" alt="User Image" class="img-fluid img-thumbnail">
					</div>
					<div class="col-12">
						<form method="post" class="form">
							<div class="mb-3">
								<label for="status" class="form-label fw-bold">Status</label>
								<select class="form-select" aria-label="Status" id="status" name="status">
									<option value="1" <?php if ($viewItem["status"] == 1){ echo "selected";}?>>Active</option>
									<option value="2" <?php if ($viewItem["status"] == 2){ echo "selected";}?>>Inactive</option>
									<option value="0" <?php if ($viewItem["status"] == 0){ echo "selected";}?>>Unverified</option>
								</select>
							</div>
							<div class="mb-3">
								<label for="username" class="form-label fw-bold">Username</label>
								<input type="text" class="form-control" id="username" name="username" aria-describedby="username" value="<?php echo $viewItem["username"]; ?>">
							</div>
							<div class="mb-3">
								<label for="email" class="form-label fw-bold">Email address</label>
								<input type="email" class="form-control" id="email" name="email" aria-describedby="email" value="<?php echo $viewItem["email"]; ?>">
							</div>
							<button type="submit" class="btn btn-success" name="update">Save</button>
						</form>
					</div>
				</div>
			</div>
		</section>
	<?php endif ?>
<?php endif ?>


<?php 
	/*=====================================
	=            Pastes                    =
	=====================================*/
	?>


	<?php if ($page == "pastes"): ?>
		<?php if (isset($viewItem) && !empty($viewItem)): ?>

		<section>
			<div class="container" id="my-pastes">
				<div class="row">
					<div class="col-6 table-responsive">
						<table class="table table-hover text-nowrap">
							<thead>
								<tr>
									<th scope="col">Info</th>
									<th scope="col">Data</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th>Title</th>
									<td><?php echo $viewItem["title"]; ?></td>
								</tr>
								<tr>
									<th>Owner</th>
									<td><?php echo $viewItem["id_user"]; ?></td>
								</tr>
								<tr>
									<th>Date</th>
									<td><?php echo $viewItem["date"]; ?></td>
								</tr>
								<tr>
									<th>Status</th>
									<td>
										<?php 
										switch ($viewItem["status"]) 
										{
											case '0':
											echo '<span class="badge bg-primary">Unverified</span>';
											break;
											case '1':
											echo '<span class="badge bg-success">Active</span>';
											break;
											case '2':
											echo '<span class="badge bg-secondary">Expired</span>';
											break;
											case '3':
											echo '<span class="badge bg-danger">Removed</span>';
											break;

											default:
											echo '<span class="badge bg-success">Active</span>';
											break;
										}
										?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-3">
						<!--image-->
					</div>
					<div class="col-12">
						<form method="post" class="form">
							<div class="mb-3">
								<label for="status" class="form-label fw-bold">Status</label>
								<select class="form-select" aria-label="Status" id="status" name="status">
									<option value="1" <?php if ($viewItem["status"] == 1){ echo "selected";}?>>Active</option>
									<option value="2" <?php if ($viewItem["status"] == 2){ echo "selected";}?>>Expired</option>
									<option value="3" <?php if ($viewItem["status"] == 3){ echo "selected";}?>>Removed</option>
								</select>
							</div>
							<div class="mb-3">
								<label for="title" class="form-label fw-bold">Title</label>
								<input type="text" class="form-control" id="title" name="title" aria-describedby="title" value="<?php echo $viewItem["title"]; ?>">
							</div>
							<div class="mb-3">
								<label for="content" class="form-label fw-bold">Content</label>
								<textarea id="note" name="content" id="content" required><?php if (isset($viewItem) && $viewItem == "error") {  echo $_POST["content"];}else{  echo $viewItem["content"];} ?></textarea>
							</div>
							<button type="submit" class="btn btn-success" name="update">Save</button>
						</form>
					</div>
				</div>
			</div>
		</section>

	<?php endif ?>
<?php endif ?>


<?php 
	/*=====================================
	=            Pages                    =
	=====================================*/
	?>


	<?php if ($page == "pages"): ?>
		<?php if (isset($viewItem) && !empty($viewItem)): ?>

		<section>
			<div class="container" id="my-pastes">
				<div class="row">
					<div class="col-6 table-responsive">
						<table class="table table-hover text-nowrap">
							<thead>
								<tr>
									<th scope="col">Info</th>
									<th scope="col">Data</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th>Title</th>
									<td><?php echo $viewItem["title"]; ?></td>
								</tr>
								<tr>
									<th>Date</th>
									<td><?php echo $viewItem["date"]; ?></td>
								</tr>
								<tr>
									<th>Status</th>
									<td>
										<?php 
										switch ($viewItem["status"]) 
										{
											case '0':
											echo '<span class="badge bg-secondary">Inactive</span>';
											break;
											case '1':
											echo '<span class="badge bg-success">Active</span>';
											break;
											
											default:
											echo '<span class="badge bg-success">Active</span>';
											break;
										}
										?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-3">
						<!--image-->
					</div>
					<div class="col-12">
						<form method="post" class="form">
							<div class="mb-3">
								<label for="status" class="form-label fw-bold">Status</label>
								<select class="form-select" aria-label="Status" id="status" name="status">
									<option value="0" <?php if ($viewItem["status"] == 0){ echo "selected";}?>>Inactive</option>
									<option value="1" <?php if ($viewItem["status"] == 1){ echo "selected";}?>>Active</option>
								</select>
							</div>
							<div class="mb-3">
								<label for="title" class="form-label fw-bold">Title</label>
								<input type="text" class="form-control" id="title" name="title" aria-describedby="title" value="<?php echo $viewItem["title"]; ?>">
							</div>
							<div class="mb-3">
								<label for="slug" class="form-label fw-bold">Slug</label>
								<input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug" value="<?php echo $viewItem["slug"]; ?>">
							</div>
							<div class="mb-3">
								<label for="content" class="form-label fw-bold">Content</label>
								<textarea id="note" name="content" id="content" required><?php if (isset($viewItem) && $viewItem == "error") {  echo $_POST["content"];}else{  echo $viewItem["content"];} ?></textarea>
							</div>
							<button type="submit" class="btn btn-success" name="update">Save</button>
						</form>
					</div>
				</div>
			</div>
		</section>

	<?php endif ?>
<?php endif ?>


<?php 
	/*=====================================
	=            Announcements            =
	=====================================*/
	?>


	<?php if ($page == "announcements"): ?>
		<?php if (isset($viewItem) && !empty($viewItem)): ?>

		<section>
			<div class="container" id="my-pastes">
				<div class="row">
					<div class="col-6 table-responsive">
						<table class="table table-hover text-nowrap">
							<thead>
								<tr>
									<th scope="col">Info</th>
									<th scope="col">Data</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th>Title</th>
									<td><?php echo $viewItem["title"]; ?></td>
								</tr>
								<tr>
									<th>Date</th>
									<td><?php echo $viewItem["date"]; ?></td>
								</tr>
								<tr>
									<th>Status</th>
									<td>
										<?php 
										switch ($viewItem["status"]) 
										{
											case '0':
											echo '<span class="badge bg-secondary">Inactive</span>';
											break;
											case '1':
											echo '<span class="badge bg-success">Active</span>';
											break;

											default:
											echo '<span class="badge bg-success">Active</span>';
											break;
										}
										?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-3">
						<!--image-->
					</div>
					<div class="col-12">
						<form method="post" class="form">
							<div class="mb-3">
								<label for="status" class="form-label fw-bold">Status</label>
								<select class="form-select" aria-label="Status" id="status" name="status">
									<option value="0" <?php if ($viewItem["status"] == 0){ echo "selected";}?>>Inactive</option>
									<option value="1" <?php if ($viewItem["status"] == 1){ echo "selected";}?>>Active</option>
								</select>
							</div>
							<div class="mb-3">
								<label for="title" class="form-label fw-bold">Title</label>
								<input type="text" class="form-control" id="title" name="title" aria-describedby="title" value="<?php echo $viewItem["title"]; ?>">
							</div>
							<div class="mb-3">
								<label for="content" class="form-label fw-bold">Content</label>
								<textarea id="note" name="content" id="content" required><?php if (isset($viewItem) && $viewItem == "error") {  echo $_POST["content"];}else{  echo $viewItem["content"];} ?></textarea>
							</div>
							<button type="submit" class="btn btn-success" name="update">Save</button>
						</form>
					</div>
				</div>
			</div>
		</section>

	<?php endif ?>
<?php endif ?>


<?php
/*===============================
=            Reports            =
===============================*/
?>


<?php if ($page == "reports"): ?>
	<?php if (isset($viewItem) && !empty($viewItem)): ?>

	<section>
		<div class="container" id="my-pastes">
			<div class="row">
				<div class="col-6 table-responsive">
					<table class="table table-hover text-nowrap">
						<thead>
							<tr>
								<th scope="col">Info</th>
								<th scope="col">Data</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<th>Title</th>
								<td><a href="<?php echo $urlWeb.'/'.$viewItem["slug"];?>"><?php echo $viewItem["slug"]; ?></a></td>
							</tr>
							<tr>
								<th>Date</th>
								<td><?php echo $viewItem["date"]; ?></td>
							</tr>
							<tr>
								<th>Ip</th>
								<td><?php echo $viewItem["ip"]; ?></td>
							</tr>
							<tr>
								<th>Status</th>
								<td>
									<?php 
									switch ($viewItem["status"]) 
									{
										case '0':
										echo '<span class="badge bg-danger">Unsolved</span>';
										break;
										case '1':
										echo '<span class="badge bg-success">Solved</span>';
										break;
										default:
										echo '<span class="badge bg-success">Active</span>';
										break;
									}
									?>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="col-3">
					<!--image-->
				</div>
				<div class="col-12">
					<form method="post" class="form">
						<div class="mb-3">
							<label for="status" class="form-label fw-bold">Status</label>
							<select class="form-select" aria-label="Status" id="status" name="status">
								<option value="0" <?php if ($viewItem["status"] == 0){ echo "selected";}?>>Unsolved</option>
								<option value="1" <?php if ($viewItem["status"] == 1){ echo "selected";}?>>Solved</option>
							</select>
						</div>
						<div class="mb-3">
							<label for="commentary" class="form-label fw-bold">Content</label>
							<textarea id="note" name="commentary" id="commentary" required><?php if (isset($viewItem) && $viewItem == "error") {  echo $_POST["commentary"];}else{  echo $viewItem["commentary"];} ?></textarea>
						</div>
						<button type="submit" class="btn btn-success" name="update">Save</button>
					</form>
				</div>
			</div>
		</div>
	</section>
<?php endif ?>
<?php endif ?>
	<?php if ($page == "shorteners"): ?>
	<?php if (isset($viewItem) && !empty($viewItem)): ?>

	<section>
		<div class="container" id="my-pastes">
			<div class="row">
				<div class="col-6 table-responsive">
					<table class="table table-hover text-nowrap">
						<thead>
							<tr>
								<th scope="col">Info</th>
								<th scope="col">Data</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<th>Name</th>
								<td><a href="<?php echo $viewItem[$rutas[3]]["url"]; ?>" target="_blank"><?php echo $viewItem[$rutas[3]]["name"]; ?></a></td>
							</tr>
							<tr>
								<th>Date</th>
								<td><?php echo $viewItem[$rutas[3]]["url"]; ?></td>
							</tr>
							<tr>
								<th>Status</th>
								<td>
									<?php 
									switch ($viewItem[$rutas[3]]["status"]) 
									{
										case '0':
										echo '<span class="badge bg-danger">Inactive</span>';
										break;
										case '1':
										echo '<span class="badge bg-success">Active</span>';
										break;
										default:
										echo '<span class="badge bg-success">Active</span>';
										break;
									}
									?>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="col-3">
					<!--image-->
				</div>
				<div class="col-12">
					<form method="post" class="form">
						<div class="mb-3">
							<label for="status" class="form-label fw-bold">Status</label>
							<select class="form-select" aria-label="Status" id="status" name="status">
								<option value="0" <?php if ($viewItem[$rutas[3]]["status"] == 0){ echo "selected";}?>>Inactive</option>
								<option value="1" <?php if ($viewItem[$rutas[3]]["status"] == 1){ echo "selected";}?>>Active</option>
							</select>
						</div>
						<div class="mb-3">
							<label for="name" class="form-label fw-bold">Name</label>
							<input type="text" class="form-control" id="name" name="name" aria-describedby="name" value="<?php echo $viewItem[$rutas[3]]["name"]; ?>">
						</div>
						<input type="hidden" name="item" value="<?php echo $rutas[3];?>">
						<div class="mb-3">
							<label for="url" class="form-label fw-bold">Url</label>
							<input type="text" class="form-control" id="url" name="url" aria-describedby="url" value="<?php echo $viewItem[$rutas[3]]["url"]; ?>">
						</div>
						<button type="submit" class="btn btn-success" name="update">Save</button>
					</form>
				</div>
			</div>
		</div>
	</section>
<?php endif ?>
	
	<?php endif ?>

<?php /*scripts usados*/ ?>
<script>
	$('#note').summernote({
		placeholder: '',
		tabsize: 2,
		height: 350,
		toolbar: [
		['font', ['bold', 'underline']],
		['color', ['color']],
		['para', ['ul', 'ol']],
		['table', ['table']],
		['insert', ['link']]
		]
	});
</script>