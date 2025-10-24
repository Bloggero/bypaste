<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<?php 
	/*=====================================
	=            Users                    =
	=====================================*/
	?>
	<?php if ($page == "users"): ?>
		<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>
			<section>
				<div class="container" id="my-pastes">
					<div class="row">
						<div class="col-8">
							<form method="post" class="form">
								<div class="mb-3">
									<label for="username" class="form-label fw-bold">Username</label>
									<input type="text" class="form-control" id="username" name="username" aria-describedby="username" placeholder="Username" required>
								</div>
								<div class="mb-3">
									<label for="email" class="form-label fw-bold">Email</label>
									<input type="email" class="form-control" id="email" name="email" aria-describedby="email" placeholder="email" required>
								</div>
								<div class="mb-3">
									<label for="password" class="form-label fw-bold">Password</label>
									<input type="password" class="form-control" id="password" name="password" aria-describedby="password" placeholder="password" required>
								</div>
								<div class="mb-3">
									<label for="role" class="form-label fw-bold">Role</label>
									<select class="form-select" aria-label="role" id="role" name="role">
										<option value="member" active>Member</option>
										<option value="admin">Admin</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="status" class="form-label fw-bold">Status</label>
									<select class="form-select" aria-label="Status" id="status" name="status">
										<option value="0">Unverified</option>
										<option value="1" selected>Active</option>
										<option value="2">Inactive</option>
									</select>
								</div>
								<button type="submit" class="btn btn-success" name="add">Save</button>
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
		<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>
			<section>
				<div class="container" id="my-pastes">
					<div class="row">
						<div class="col-8">
							<form method="post" class="form">
								<div class="mb-3">
									<label for="title" class="form-label fw-bold">Title</label>
									<input type="text" class="form-control" id="title" name="title" aria-describedby="title" placeholder="title" required>
								</div>
								<div class="mb-3">
									<label for="slug" class="form-label fw-bold">slug</label>
									<input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug" placeholder="slug" required>
								</div>
								<div class="mb-3">
									<label for="status" class="form-label fw-bold">Status</label>
									<select class="form-select" aria-label="Status" id="status" name="status">
										<option value="0">Inactive</option>
										<option value="1" selected>Active</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="content" class="form-label fw-bold">Content</label>
									<textarea id="note" name="content" id="content" required><?php if (isset($addItem) && $addItem == "error") {  echo $_POST["content"];} ?></textarea>
								</div>
								<button type="submit" class="btn btn-success" name="add">Save</button>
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
		<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>

			<section>
				<div class="container" id="my-pastes">
					<div class="row">
						<div class="col-8">
							<form method="post" class="form">
								<div class="mb-3">
									<label for="title" class="form-label fw-bold">Title</label>
									<input type="text" class="form-control" id="title" name="title" aria-describedby="title" placeholder="title" required>
								</div>
								<div class="mb-3">
									<label for="status" class="form-label fw-bold">Status</label>
									<select class="form-select" aria-label="Status" id="status" name="status">
										<option value="0">Inactive</option>
										<option value="1" selected>Active</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="content" class="form-label fw-bold">Content</label>
									<textarea id="note" name="content" id="content" required><?php if (isset($addItem) && $addItem == "error") {  echo $_POST["content"];} ?></textarea>
								</div>
								<button type="submit" class="btn btn-success" name="add">Save</button>
							</form>
						</div>
					</div>
				</div>
			</section>

		<?php endif ?>
	<?php endif ?>
	<?php if ($page == "shorteners"): ?>
		<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>
		<section>
				<div class="container" id="my-pastes">
					<div class="row">
						<div class="col-8">
							<form method="post" class="form">
								<div class="mb-3">
									<label for="name" class="form-label fw-bold">Name</label>
									<input type="text" class="form-control" id="name" name="name" aria-describedby="name" placeholder="name" required>
								</div>
								<div class="mb-3">
									<label for="url" class="form-label fw-bold">Url [https://example.com/]</label>
									<input type="text" class="form-control" id="url" name="url" aria-describedby="url" placeholder="url" required>
								</div>
								<div class="mb-3">
									<label for="status" class="form-label fw-bold">Status</label>
									<select class="form-select" aria-label="Status" id="status" name="status">
										<option value="0">Inactive</option>
										<option value="1" selected>Active</option>
									</select>
								</div>
								
								<button type="submit" class="btn btn-success" name="add">Save</button>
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