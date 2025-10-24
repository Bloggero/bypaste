<?php 

$infoAdmin = ControladorAdmin::ctrDashboard($_SESSION["token_user"], $_SESSION["role"]);

 ?>
 <section>
 	<div class="container" id="my-pastes">
 		<div class="row">
 			<div class="col-12">
 				<h1  class="fw-bold text-uppercase">DASHBOARD</h1>
 				<hr />
 			</div>
 			<div class="col-12">
 				<div class="card-group">
 				<div class="card text-white bg-primary mb-3 me-3" style="max-width: 13rem; margin-left: 5rem:">
 					<div class="card-header text-uppercase fw-bold"><i class="fas fa-users"></i> Users</div>
 					<div class="card-body">
 						<h5 class="card-title"><?php echo $infoAdmin["users"][0];?></h5>
 						<p class="card-text text-center"><a href="<?php echo $urlWeb;?>/admin/users" class="text-reset text-decoration-underline">View Users</a></p>
 					</div>
 				</div>
 				<div class="card text-white bg-success mb-3 me-3" style="max-width: 13rem; margin-left: 5rem:">
 					<div class="card-header text-uppercase fw-bold"><i class="fas fa-clipboard"></i> Pastes</div>
 					<div class="card-body">
 						<h5 class="card-title"><?php echo $infoAdmin["pastes"][0];?></h5>
 						<p class="card-text text-center"><a href="<?php echo $urlWeb;?>/admin/pastes" class="text-reset text-decoration-underline">View Pastes</a></p>
 					</div>
 				</div>
 				<div class="card text-white bg-danger mb-3 me-3" style="max-width: 13rem; margin-left: 5rem:">
 					<div class="card-header text-uppercase fw-bold"><i class="fas fa-flag"></i> Reports</div>
 					<div class="card-body">
 						<h5 class="card-title"><?php echo $infoAdmin["reports"][0];?></h5>
 						<p class="card-text text-center"><a href="<?php echo $urlWeb;?>/admin/reports" class="text-reset text-decoration-underline">View Reports</a></p>
 					</div>
 				</div>

 				</div>
 			</div>
 			<div class="col-6">
 				<h5 class="fw-bold text-uppercase">Pastes</h5>
 				<div class="d-grid gap-2">
 					<a href="<?php echo $urlWeb.'/member/new'; ?>" class="btn btn-secondary"><i class="fas fa-plus"></i> New Paste</a>
 				</div>
 				<table class="table table-responsive table-hover">
 					<thead>
 						<tr>
 							<th scope="col">Title</th>
 							<th scope="col">Owner</th>
 							<th scope="col">Status</th>
 							<th scope="col">Skills</th>
 							<th scope="col">Created</th>
 							<th scope="col">Actions</th>
 						</tr>
 					</thead>
 					<tbody>
 						<?php foreach ($infoAdmin["lastPastes"] as $key => $value): ?>
 							<tr>
 								<th scope="row" width="300px"><a href="<?php echo $urlWeb.'/'.$value["slug"];?>"><?php echo $value["title"];?></a></th>
 								<td><?php echo $value["id_user"]; ?></td>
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
											<?php if ($value["shortener"] == 1): ?>
												<label><i class="fas fa-paper-plane" title="Shortener"></i></label>
											<?php endif ?>
 								</td>
 								<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></td>

 								<td>
 									<div class="btn-group btn-group-toggle" data-toggle="buttons">
 										<a href="<?php echo $urlWeb.'/admin/pastes/edit/'.$value["slug"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
 									</div>
 								</td>
 							</tr>
 						<?php endforeach ?>
 					</tbody>
 				</table>
 			</div>
 						<div class="col-6">
 				<h5 class="fw-bold text-uppercase">Users</h5>
 				<div class="d-grid gap-2">
 					<a href="<?php echo $urlWeb.'/admin/users/add'; ?>" class="btn btn-secondary"><i class="fas fa-plus"></i> New User</a>
 				</div>
 				<table class="table table-responsive table-hover">
 					<thead>
 						<tr>
 							<th scope="col">ID</th>
 							<th scope="col">Username</th>
 							<th scope="col">Status</th>
 							<th scope="col">IP</th>
 							<th scope="col">Created</th>
 							<th scope="col">Actions</th>
 						</tr>
 					</thead>
 					<tbody>
 						<?php foreach ($infoAdmin["lastUsers"] as $key => $value): ?>
 							<tr>
 								<td><?php echo $value["id"]; ?></td>
 								<th scope="row" width="300px"><a href="<?php echo $urlWeb.'/profile/'.$value["username"];?>"><?php echo $value["username"];?></a></th>
 								<td>
											<?php 
											switch ($value["status"]) 
											{
												case '0':
												echo '<span class="badge bg-dark">Unverified</span>';
												break;
												case '1':
												echo '<span class="badge bg-success">Active</span>';
												break;
												case '2':
												echo '<span class="badge bg-danger">Inactive</span>';
												break;
												default:
												echo '<span class="badge bg-warning">Active</span>';
												break;
											}
											?>
								</td>
 								<td><?php echo substr($value["ip"],0, 15); ?></td>
 								<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></td>
 								<td>
 									<div class="btn-group btn-group-toggle" data-toggle="buttons">
 										<!--Boton editar-->
 										<a href="<?php echo $urlWeb.'/admin/users/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
 									</div>
 								</td>
 							</tr>
 						<?php endforeach ?>
 					</tbody>
 				</table>
 			</div>
 			<div class="col-12">
 				<hr>
 				<h5 class="fw-bold text-uppercase">Reports</h5>
 				<div class="d-grid gap-2">
 				</div>
 				<table class="table table-responsive table-hover">
 					<thead>
 						<tr>
 							<th scope="col">ID</th>
 							<th scope="col">Title</th>
 							<th scope="col">Commentary</th>
 							<th scope="col">Ip</th>
 							<th scope="col">Created</th>
 							<th scope="col">Actions</th>
 						</tr>
 					</thead>
 					<tbody>
 						<?php foreach ($infoAdmin["lastReports"] as $key => $value): ?>
 							<tr>
 								<td><?php echo $value["id"]; ?></td>
 								<th scope="row" width="300px"><a href="<?php echo $urlWeb.'/'.$value["slug"];?>"><?php echo $value["slug"];?></a></th>
 								<td><?php echo $value["commentary"]; ?></td>
 								<td><?php echo $value["ip"]; ?></td>
 								<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
 								<td>
 									<div class="btn-group btn-group-toggle" data-toggle="buttons">
 										<!--Boton editar-->
 										<a href="<?php echo $urlWeb.'/admin/reports/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
 									</div>
 								</td>
 							</tr>
 						<?php endforeach ?>
 					</tbody>
 				</table>
 				<hr>
 			</div>
 			<div class="col-6">
 				<h5 class="fw-bold text-uppercase">Anuncements</h5>
 				<div class="d-grid gap-2">
 					<a href="<?php echo $urlWeb.'/admin/announcements/add'; ?>" class="btn btn-secondary"><i class="fas fa-plus"></i> New Anuncement</a>
 				</div>
 				<table class="table table-responsive table-hover">
 					<thead>
 						<tr>
 							<th scope="col">ID</th>
 							<th scope="col">Title</th>
 							<th scope="col">Published</th>
 							<th scope="col">Created</th>
 							<th scope="col">Actions</th>
 						</tr>
 					</thead>
 					<tbody>
 						<?php foreach ($infoAdmin["lastAnnouncements"] as $key => $value): ?>
 							<tr>
 								<td><?php echo $value["id"]; ?></td>
 								<th scope="row" width="300px"><?php echo $value["title"];?></th>
 								<td>
											<?php 
											switch ($value["status"]) 
											{
												case '1':
												echo '<span class="badge bg-success">Yes</span>';
												break;
												case '0':
												echo '<span class="badge bg-dark">No</span>';
												break;
												default:
												echo '<span class="badge bg-warning">Active</span>';
												break;
											}
											?>
								</td>
 								<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></td>
 								<td>
 									<div class="btn-group btn-group-toggle" data-toggle="buttons">
 										<!--Boton editar-->
 										<a href="<?php echo $urlWeb.'/admin/announcements/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
 									</div>
 								</td>
 							</tr>
 						<?php endforeach ?>
 					</tbody>
 				</table>
 			</div>
 			<div class="col-6">
 				<h5 class="fw-bold text-uppercase">Pages</h5>
 				<div class="d-grid gap-2">
 					<a href="<?php echo $urlWeb.'/admin/pages/add'; ?>" class="btn btn-secondary"><i class="fas fa-plus"></i> New Page</a>
 				</div>
 				<table class="table table-responsive table-hover">
 					<thead>
 						<tr>
 							<th scope="col">ID</th>
 							<th scope="col">Title</th>
 							<th scope="col">Published</th>
 							<th scope="col">Created</th>
 							<th scope="col">Actions</th>
 						</tr>
 					</thead>
 					<tbody>
 						<?php foreach ($infoAdmin["lastPages"] as $key => $value): ?>
 							<tr>
 								<td><?php echo $value["id"]; ?></td>
 								<th scope="row" width="300px"><a href="<?php echo $urlWeb.'/pages/'.$value["slug"];?>"><?php echo $value["title"];?></a></th>
 									<td>
											<?php 
											switch ($value["status"]) 
											{
												case '1':
												echo '<span class="badge bg-success">Yes</span>';
												break;
												case '0':
												echo '<span class="badge bg-dark">No</span>';
												break;
												default:
												echo '<span class="badge bg-warning">Active</span>';
												break;
											}
											?>
								</td>
 								<td width="150px"><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></td>
 								<td>
 									<div class="btn-group btn-group-toggle" data-toggle="buttons">
 										<!--Boton editar-->
 										<a href="<?php echo $urlWeb.'/admin/pages/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
 									</div>
 								</td>
 							</tr>
 						<?php endforeach ?>
 					</tbody>
 				</table>
 			</div>
 		</div>
 	</div>
 </section>