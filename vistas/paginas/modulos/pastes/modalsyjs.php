<div class="modal fade" id="report-issue" tabindex="-1" aria-labelledby="reportIssue" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="reportIssue">Report Issue</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="form-report" method="post">
					<div class="mb-3">
						<label for="reason-report" class="col-form-label">Reason</label>
						<textarea name="reason-report" id="reason-report" cols="30" rows="10" class="form-control" placeholder="Write your reason" required></textarea>
					</div>
					<input type="hidden" name="slug-report" value="<?php echo $infoPaste["slug"];?>">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-danger" name="send-report">Send Report</button>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="share" tabindex="-1" aria-labelledby="share" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="share">Share this paste</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<section id="shared-paste" class="p-3">
					<div class="input-group mb-3">
						<label class="input-group-text" for="url">URL:</label>
						<textarea class="form-control" aria-label="URL" id="url" onclick="slturl()" rows="1"><?php echo $urlWeb."/".$rutas[0]; ?></textarea>
						<button class="btn btn-success" type="button" id="button-addon1" onclick="sltcopurl()" data-clipboard-target="#url">Copy</button>
					</div>
					<div class="input-group mb-3">
						<label class="input-group-text" for="html">HTML:</label>
						<textarea class="form-control" aria-label="HTML" id="html" onclick="slthtml()" rows="1"><a href="<?php echo $urlWeb."/".$rutas[0]; ?>" target="_blank"><?php echo $infoPaste["title"]; ?></a></textarea>
						<button class="btn btn-success" type="button" id="button-addon2" onclick="sltcophtml()" data-clipboard-target="#html">Copy</button>
					</div>
					<div class="input-group">
						<label class="input-group-text" for="foro">FORUMS:</label>
						<textarea class="form-control" aria-label="FOROS" id="foro" onclick="sltforo()" rows="1">[url=<?php echo $urlWeb."/".$rutas[0]. "]".$infoPaste["title"]; ?>[/url]</textarea>
						<button class="btn btn-success" type="button" id="button-addon3" onclick="sltcopforo()" data-clipboard-target="#foro">Copy</button>
					</div>
				</section>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<script>
	function slturl() {
		document.getElementById("url").select();
	}
	function slthtml() {
		document.getElementById("html").select();
	}
	function sltforo() {
		document.getElementById("foro").select();
	}
	function sltpaste(){
		var k = document.getElementById("button-addon4");
		k.setAttribute("class", "btn btn-primary btn-sm");
		k.innerText = "Copied!";
		setTimeout(function(){ k.innerText = "Copy"; }, 1000);
		setTimeout(function(){ k.setAttribute("class", "btn btn-success btn-sm"); }, 1000);
	}
	function sltcopurl(){
		var k = document.getElementById("button-addon1");
		k.setAttribute("class", "btn btn-primary");
		k.innerText = "Copied!";
		setTimeout(function(){ k.innerText = "Copy"; }, 1000);
		setTimeout(function(){ k.setAttribute("class", "btn btn-success"); }, 1000);
	}
	function sltcophtml(){
		var k = document.getElementById("button-addon2");
		k.setAttribute("class", "btn btn-primary");
		k.innerText = "Copied!";
		setTimeout(function(){ k.innerText = "Copy"; }, 1000);
		setTimeout(function(){ k.setAttribute("class", "btn btn-success"); }, 1000);
	}
	function sltcopforo(){
		var k = document.getElementById("button-addon3");
		k.setAttribute("class", "btn btn-primary");
		k.innerText = "Copied!";
		setTimeout(function(){ k.innerText = "Copy"; }, 1000);
		setTimeout(function(){ k.setAttribute("class", "btn btn-success"); }, 1000);
	}
</script>
