<?php if ($page == "users"): ?>
	<section>
		<div class="container" id="my-pastes">
			<div class="row">
				<div class="col-12">
					<h1 class="fw-bold text-uppercase">Users</h1>
					<hr />
				</div>
				<div class="col-12">
					<form method="get" class="form float-end">
						<div class="input-group mb-3">
							<input type="text" name="search" id="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
							<button class="btn btn-warning" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
						</div>
					</form>
					<a href="<?php echo $urlWeb;?>/admin/users/add" class="btn btn-primary"><i class="fas fa-plus"></i> New User</a>
				</div>
				<!--Content-->
				<div class="col-12 table-responsive">
					<table class="table table-hover text-nowrap">
						<thead>
							<tr>
								<th scope="col">ID</th>
								<th scope="col">User</th>
								<th scope="col">Status</th>
								<th scope="col">Ip</th>
								<th scope="col">Date</th>
								<th scope="col">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($search as $key => $value): ?>
								<?php if (empty($value["id"])): ?>
									<?php else: ?>
										<tr>
											<td><?php echo $value["id"];?></td>
											<th scope="row" width="300px"><a href="<?php echo $urlWeb;?>/profile/<?php echo $value["username"]; ?>"><?php echo $value["username"] ?></a></th>
											<td>
												<?php 
												switch ($value["status"]) 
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
											<td><?php echo $value["ip"]; ?></td>
											<td><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
											<td>
												<div class="btn-group btn-group-toggle" data-toggle="buttons">
													<a href="<?php echo $urlWeb;?>/profile/<?php echo $value["username"]; ?>" class="btn btn-primary"><i class="fas fa-eye"></i> View</a>
													<a href="<?php echo $urlWeb;?>/admin/users/edit/<?php echo $value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
												</div>
											</td>
										</tr>
									<?php endif ?>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</section>
	<?php endif ?>
	<?php if ($page == "pastes"): ?>
		<section>
			<div class="container" id="my-pastes">
				<div class="row">
					<div class="col-12">
						<h1 class="fw-bold text-uppercase">Pastes</h1>
						<hr />
					</div>
					<div class="col-12">
						<form method="get" class="form float-end">
							<div class="input-group mb-3">
								<input type="text" name="search" id="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
								<button class="btn btn-warning" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
							</div>
						</form>
						<a href="<?php echo $urlWeb;?>/member/new" class="btn btn-primary"><i class="fas fa-plus"></i> New Paste</a>
					</div>
					<div class="col-12 table-responsive">
						<table class="table table-hover text-nowrap">
							<thead>
								<tr>
									<th scope="col">Title</th>
									<th scope="col">Slug</th>
									<th scope="col">Status</th>
									<th scope="col">Date</th>
									<th scope="col">Views</th>
									<th scope="col">Skill</th>
									<th scope="col">Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($search as $key => $value): ?>
									<?php if (empty($value["id"])): ?>
										<?php else: ?>
											<tr>
												<th scope="row" width="300px"><a href="<?php echo $urlWeb."/".$value["slug"];?>"><?php echo $value["title"] ?></a></th>
												<td><?php echo $value["slug"] ?></td>
												<td>
													<?php 
													switch ($value["status"]) 
													{
														case '1':
														echo '<span class="badge bg-success">Active</span>';
														break;
														case '2':
														echo '<span class="badge bg-dark">Expired</span>';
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
												<td><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
												<td><?php echo $value["views"]; ?></td>
												<td>
													<?php if (!empty($value["password"])): ?>
														<i class="fas fa-lock" title="Password"></i>
													<?php endif ?>
													<?php if ($value["captcha"] == 1): ?>
														<i class="fas fa-robot" title="Captcha"></i>
													<?php endif ?>
													<?php if ($value["list"] == 1): ?>
														<i class="fas fa-globe-americas" title="Public"></i>
														<?php else: ?>
															<i class="fas fa-user-secret" title="Unlisted"></i>
														<?php endif ?>
													</td>

													<td>
														<div class="btn-group btn-group-toggle" data-toggle="buttons">
															<!--Boton editar-->
															<a href="<?php echo $urlWeb;?>/admin/pastes/edit/<?php echo $value["slug"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
														</div>
													</td>
												</tr>
											<?php endif ?>
										<?php endforeach ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</section>
			<?php endif ?>
			<?php if ($page == "reports"): ?>
				<section>
					<div class="container" id="my-pastes">
						<div class="row">
							<div class="col-12">
								<h1 class="fw-bold text-uppercase">Reports</h1>
								<hr />
							</div>
							<div class="col-12">
								<form method="get" class="form float-end">
									<div class="input-group mb-3">
										<input type="text" name="search" id="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
										<button class="btn btn-warning" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
									</div>
								</form>
							</div>
							<!--Content-->
							<div class="col-12 table-responsive">
								<table class="table table-hover text-nowrap">
									<thead>
										<tr>
											<th scope="col">Url</th>
											<th scope="col">Commentary</th>
											<th scope="col">Status</th>
											<th scope="col">Ip</th>
											<th scope="col">Date</th>
											<th scope="col">Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($search as $key => $value): ?>
											<?php if (empty($value["id"])): ?>
												<?php else: ?>
													<tr>
														<th scope="row" width="300px"><a href="<?php echo $urlWeb."/".$value["slug"];?>"><?php echo $value["slug"] ?></a></th>
														<td><?php echo $value["commentary"]; ?></td>
														<td>
															<?php 
															switch ($value["status"]) 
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
														<td><?php echo $value["ip"]; ?></td>
														<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
														<td>
															<div class="btn-group btn-group-toggle" data-toggle="buttons">
																<a href="<?php echo $urlWeb.'/admin/reports/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
															</div>
														</td>
													</tr>
												<?php endif ?>
											<?php endforeach ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</section>
					<?php endif ?>