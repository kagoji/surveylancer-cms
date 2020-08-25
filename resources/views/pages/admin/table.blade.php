@extends('layout.master')
@section('content')

	<div class="modal fade" id="panel-config" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
						&times;
					</button>
					<h4 class="modal-title">Panel Configuration</h4>
				</div>
				<div class="modal-body">
					Here will be a configuration form
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">
						Close
					</button>
					<button type="button" class="btn btn-primary">
						Save changes
					</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
	<div class="container">
		<!-- start: PAGE HEADER -->
		<div class="row">
			<div class="col-sm-12">
				<!-- start: STYLE SELECTOR BOX -->
				<div id="style_selector" class="hidden-xs">
					<div id="style_selector_container">
						<div class="style-main-title">
							Style Selector
						</div>
						<div class="box-title">
							Choose Your Layout Style
						</div>
						<div class="input-box">
							<div class="input">
								<select name="layout">
									<option value="default">Wide</option><option value="boxed">Boxed</option>
								</select>
							</div>
						</div>
						<div class="box-title">
							Choose Your Header Style
						</div>
						<div class="input-box">
							<div class="input">
								<select name="header">
									<option value="fixed">Fixed</option><option value="default">Default</option>
								</select>
							</div>
						</div>
						<div class="box-title">
							Choose Your Footer Style
						</div>
						<div class="input-box">
							<div class="input">
								<select name="footer">
									<option value="default">Default</option><option value="fixed">Fixed</option>
								</select>
							</div>
						</div>
						<div class="box-title">
							Backgrounds for Boxed Version
						</div>
						<div class="images boxed-patterns">
							<a id="bg_style_1" href="#"><img alt="" src="assets/images/bg.png"></a>
							<a id="bg_style_2" href="#"><img alt="" src="assets/images/bg_2.png"></a>
							<a id="bg_style_3" href="#"><img alt="" src="assets/images/bg_3.png"></a>
							<a id="bg_style_4" href="#"><img alt="" src="assets/images/bg_4.png"></a>
							<a id="bg_style_5" href="#"><img alt="" src="assets/images/bg_5.png"></a>
						</div>
						<div class="box-title">
							5 Predefined Color Schemes
						</div>
						<div class="images icons-color">
							<a id="light" href="#"><img class="active" alt="" src="assets/images/lightgrey.png"></a>
							<a id="dark" href="#"><img alt="" src="assets/images/darkgrey.png"></a>
							<a id="black_and_white" href="#"><img alt="" src="assets/images/blackandwhite.png"></a>
							<a id="navy" href="#"><img alt="" src="assets/images/navy.png"></a>
							<a id="green" href="#"><img alt="" src="assets/images/green.png"></a>
						</div>
						<div class="box-title">
							Style it with LESS
						</div>
						<div class="images">
							<div class="form-group">
								<label> Basic </label>
								<input type="text" value="#ffffff" class="color-base">
								<div class="dropdown">
									<a class="add-on dropdown-toggle" data-toggle="dropdown"><i style="background-color: #ffffff"></i></a>
									<ul class="dropdown-menu pull-right">
										<li>
											<div class="colorpalette"></div>
										</li>
									</ul>
								</div>
							</div>
							<div class="form-group">
								<label> Text </label>
								<input type="text" value="#555555" class="color-text">
								<div class="dropdown">
									<a class="add-on dropdown-toggle" data-toggle="dropdown"><i style="background-color: #555555"></i></a>
									<ul class="dropdown-menu pull-right">
										<li>
											<div class="colorpalette"></div>
										</li>
									</ul>
								</div>
							</div>
							<div class="form-group">
								<label> Elements </label>
								<input type="text" value="#007AFF" class="color-badge">
								<div class="dropdown">
									<a class="add-on dropdown-toggle" data-toggle="dropdown"><i style="background-color: #007AFF"></i></a>
									<ul class="dropdown-menu pull-right">
										<li>
											<div class="colorpalette"></div>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div style="height:25px;line-height:25px; text-align: center">
							<a class="clear_style" href="#"> Clear Styles </a>
							<a class="save_style" href="#"> Save Styles </a>
						</div>
					</div>
					<div class="style-toggle close"></div>
				</div>
				<!-- end: STYLE SELECTOR BOX -->
				<!-- start: PAGE TITLE & BREADCRUMB -->
				<ol class="breadcrumb">
					<li>
						<i class="clip-grid-6"></i>
						<a href="#"> Tables </a>
					</li>
					<li class="active">
						Data Table
					</li>
					<li class="search-box">
						<form class="sidebar-search">
							<div class="form-group">
								<input type="text" placeholder="Start Searching...">
								<button class="submit">
									<i class="clip-search-3"></i>
								</button>
							</div>
						</form>
					</li>
				</ol>
				<div class="page-header">
					<h1>Data Tables <small>dynamic tables samples</small></h1>
				</div>
				<!-- end: PAGE TITLE & BREADCRUMB -->
			</div>
		</div>
		<!-- end: PAGE HEADER -->
		<!-- start: PAGE CONTENT -->
		<div class="row">
			<div class="col-md-12">
				<!-- start: DYNAMIC TABLE PANEL -->
				<div class="panel panel-default">
					<div class="panel-heading">
						<i class="fa fa-external-link-square"></i>
						Dynamic Table
						<div class="panel-tools">
							<a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
							<a class="btn btn-xs btn-link panel-config" href="#panel-config" data-toggle="modal"> <i class="fa fa-wrench"></i> </a>
							<a class="btn btn-xs btn-link panel-refresh" href="#"> <i class="fa fa-refresh"></i> </a>
							<a class="btn btn-xs btn-link panel-expand" href="#"> <i class="fa fa-resize-full"></i> </a>
							<a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
						</div>
					</div>
					<div class="panel-body">
						<table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
							<thead>
								<tr>
									<th>Browser</th>
									<th class="hidden-xs">Creator</th>
									<th>Cost (
									USD)</th>
									<th class="hidden-xs"> Software license</th>
									<th>Current
									layout engine</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>Amaya</td>
									<td class="hidden-xs">W3C,
									INRIA</td>
									<td>Free</td>
									<td class="hidden-xs">W3C</td>
									<td>Amaya</td>
								</tr>
								<tr>
									<td>AOL Explorer</td>
									<td class="hidden-xs">America Online, Inc</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Trident</td>
								</tr>
								<tr>
									<td>Arora</td>
									<td class="hidden-xs">Benjamin C. Meyer</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Avant</td>
									<td class="hidden-xs">Avant Force</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Tri-engine</td>
								</tr>
								<tr>
									<td>Camino</td>
									<td class="hidden-xs">The Camino Project</td>
									<td>Free</td>
									<td class="hidden-xs">tri-license</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Chromium</td>
									<td class="hidden-xs">Google</td>
									<td>Free</td>
									<td class="hidden-xs">BSD</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Dillo</td>
									<td class="hidden-xs">The Dillo team</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>Dillo</td>
								</tr>
								<tr>
									<td>Dooble</td>
									<td class="hidden-xs">Dooble Team</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>ELinks</td>
									<td class="hidden-xs">Baudis, Fonseca, <i>et al.</i></td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>built-in</td>
								</tr>
								<tr>
									<td>Web</td>
									<td class="hidden-xs">Marco Pesenti Gritti</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Flock</td>
									<td class="hidden-xs">Flock Inc</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Galeon</td>
									<td class="hidden-xs">Marco Pesenti Gritti</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Google Chrome</td>
									<td class="hidden-xs">Google</td>
									<td>Free</td>
									<td class="hidden-xs">Google Chrome Terms of Service</td>
									<td>Blink</td>
								</tr>
								<tr>
									<td>GNU IceCat</td>
									<td class="hidden-xs">GNU</td>
									<td>Free</td>
									<td class="hidden-xs">MPL</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>iCab</td>
									<td class="hidden-xs">Alexander Clauss</td>
									<td>$20 (Pro)</td>
									<td class="hidden-xs">Proprietary</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Internet Explorer</td>
									<td class="hidden-xs">Microsoft,
									<br>
									Spyglass</td>
									<td>comes with Windows</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Trident</td>
								</tr>
								<tr>
									<td>Internet Explorer for Mac (terminated)</td>
									<td class="hidden-xs">Microsoft</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Tasman</td>
								</tr>
								<tr>
									<td>K-Meleon</td>
									<td class="hidden-xs">Dorian, KKO, <i>et al.</i></td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Konqueror</td>
									<td class="hidden-xs">KDE</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>KHTML</td>
								</tr>
								<tr>
									<td>Links</td>
									<td class="hidden-xs">Patocka, <i>et al.</i></td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>built-in</td>
								</tr>
								<tr>
									<td>Lunascape</td>
									<td class="hidden-xs">Lunascape Corporation</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Tri-engine</td>
								</tr>
								<tr>
									<td>Lynx</td>
									<td class="hidden-xs">Montulli, Grobe, Rezac, <i>et al.</i></td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>built-in</td>
								</tr>
								<tr>
									<td>Maxthon</td>
									<td class="hidden-xs">Maxthon International Limited</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Trident</td>
								</tr>
								<tr>
									<td>Midori</td>
									<td class="hidden-xs">Christian Dywan, et al.</td>
									<td>Free</td>
									<td class="hidden-xs">LGPL</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Mosaic</td>
									<td class="hidden-xs">Marc Andreessen and
									Eric Bina,
									NCSA</td>
									<td>non-commercial use</td>
									<td class="hidden-xs">Proprietary</td>
									<td>built-in</td>
								</tr>
								<tr>
									<td>Mozilla Application Suite</td>
									<td class="hidden-xs">Mozilla Foundation</td>
									<td>Free</td>
									<td class="hidden-xs">tri-license</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Mozilla Firefox</td>
									<td class="hidden-xs">Mozilla Foundation</td>
									<td>Free</td>
									<td class="hidden-xs">MPL</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Netscape (v.6-7) </td>
									<td class="hidden-xs">Netscape Communications Corporation,
									AOL</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Netscape Browser (v.8)[note 2]</td>
									<td class="hidden-xs">Mercurial Communications for
									AOL</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Gecko, Trident</td>
								</tr>
								<tr>
									<td>Netscape Communicator (v.4)[note 2]</td>
									<td class="hidden-xs">Netscape Communications</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Mosaic</td>
								</tr>
								<tr>
									<td>Netscape Navigator (v.1-4)[note 2]</td>
									<td class="hidden-xs">Netscape Communications</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Mosaic</td>
								</tr>
								<tr>
									<td>Netscape Navigator 9[note 2]</td>
									<td class="hidden-xs">Netscape Communications
									<br>
									(division of AOL)</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>NetSurf</td>
									<td class="hidden-xs">The NetSurf Developers</td>
									<td>Free</td>
									<td class="hidden-xs">GPL</td>
									<td>NetSurf built-in</td>
								</tr>
								<tr>
									<td>OmniWeb</td>
									<td class="hidden-xs">The Omni Group</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Opera</td>
									<td class="hidden-xs">Opera Software</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Presto</td>
								</tr>
								<tr>
									<td>Opera Mobile</td>
									<td class="hidden-xs">Opera Software</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Presto</td>
								</tr>
								<tr>
									<td>Origyn Web Browser</td>
									<td class="hidden-xs">Sand-labs</td>
									<td>Free</td>
									<td class="hidden-xs">BSD</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>QupZilla</td>
									<td class="hidden-xs">David Rosca</td>
									<td>Free</td>
									<td class="hidden-xs">GNU GPLv3</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Safari</td>
									<td class="hidden-xs">Apple Inc.</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>SeaMonkey</td>
									<td class="hidden-xs">SeaMonkey Council</td>
									<td>Free</td>
									<td class="hidden-xs">tri-license</td>
									<td>Gecko</td>
								</tr>
								<tr>
									<td>Shiira</td>
									<td class="hidden-xs">Happy Macintosh Developing Team</td>
									<td>Free</td>
									<td class="hidden-xs">BSD</td>
									<td>WebKit</td>
								</tr>
								<tr>
									<td>Sleipnir</td>
									<td class="hidden-xs">Fenrir Inc.</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Trident</td>
								</tr>
								<tr>
									<td>Torch Browser</td>
									<td class="hidden-xs">Torch Media</td>
									<td>Free</td>
									<td class="hidden-xs">Proprietary</td>
									<td>Webkit</td>
								</tr>
								<tr>
									<td>Uzbl</td>
									<td class="hidden-xs">Dieter Plaetinck</td>
									<td>Free</td>
									<td class="hidden-xs">GNU GPLv3</td>
									<td>Webkit</td>
								</tr>
								<tr>
									<td>WorldWideWeb (Later renamed Nexus)</td>
									<td class="hidden-xs">Tim Berners-Lee</td>
									<td>Free</td>
									<td class="hidden-xs">Public domain</td>
									<td>NeXTSTEP built-in</td>
								</tr>
								<tr>
									<td>w3m</td>
									<td class="hidden-xs">Akinori Ito</td>
									<td>Free</td>
									<td class="hidden-xs">MIT</td>
									<td>-</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<!-- end: DYNAMIC TABLE PANEL -->
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading">
						<i class="fa fa-external-link-square"></i>
						Editable Table
						<div class="panel-tools">
							<a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
							<a class="btn btn-xs btn-link panel-config" href="#panel-config" data-toggle="modal"> <i class="fa fa-wrench"></i> </a>
							<a class="btn btn-xs btn-link panel-refresh" href="#"> <i class="fa fa-refresh"></i> </a>
							<a class="btn btn-xs btn-link panel-expand" href="#"> <i class="fa fa-resize-full"></i> </a>
							<a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
						</div>
					</div>
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12 space20">
								<button class="btn btn-green add-row">
									Add New <i class="fa fa-plus"></i>
								</button>
							</div>
						</div>
						<div class="table-responsive">
							<table class="table table-striped table-hover" id="sample_2">
								<thead>
									<tr>
										<th>Full Name</th>
										<th>Role</th>
										<th>Phone</th>
										<th>Edit</th>
										<th>Delete</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Peter Clark</td>
										<td>UI Designer</td>
										<td>(641)-734-4763</td>
										<td><a href="#" class="edit-row"> Edit </a></td>
										<td><a href="#" class="delete-row"> Delete </a></td>
									</tr>
									<tr>
										<td>Nicole Bell</td>
										<td>Content Designer</td>
										<td>(741)-034-4573</td>
										<td><a href="#" class="edit-row"> Edit </a></td>
										<td><a href="#" class="delete-row"> Delete </a></td>
									</tr>
									<tr>
										<td>Steven Thompson</td>
										<td>Visual Designer</td>
										<td>(471)-543-4073</td>
										<td><a href="#" class="edit-row"> Edit </a></td>
										<td><a href="#" class="delete-row"> Delete </a></td>
									</tr>
									<tr>
										<td>Ella Patterson</td>
										<td>Web Editor</td>
										<td>(799)-994-9999</td>
										<td><a href="#" class="edit-row"> Edit </a></td>
										<td><a href="#" class="delete-row"> Delete </a></td>
									</tr>
									<tr>
										<td>Kenneth Ross</td>
										<td>Senior Designer</td>
										<td>(111)-114-1173</td>
										<td><a href="#" class="edit-row"> Edit </a></td>
										<td><a href="#" class="delete-row"> Delete </a></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

			</div>
		</div>

		<!-- end: PAGE CONTENT-->
	</div>

@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
        })
    </script>

	<script type="text/javascript" src="assets/plugins/bootbox/bootbox.min.js"></script>
	<script type="text/javascript" src="assets/plugins/jquery-mockjax/jquery.mockjax.js"></script>
@endsection
