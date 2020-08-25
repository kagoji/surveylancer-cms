@extends('layout.master')
@section('content')
            <!-- start: PANEL CONFIGURATION MODAL FORM -->
            <div class="modal fade" id="panel-config" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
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
            <!-- /.modal -->
            <!-- end: SPANEL CONFIGURATION MODAL FORM -->
            <div class="container" style="min-height: 808px;">
                <!-- start: PAGE HEADER -->
                <div class="row">
                    <div class="col-sm-12">
                        <!-- start: STYLE SELECTOR BOX -->
                        <div id="style_selector" class="hidden-xs close-style">
                            <div id="style_selector_container" style="display:block">
                                <div class="style-main-title">
                                    Style Selector
                                </div>
                                <div class="box-title">
                                    Choose Your Layout Style
                                </div>
                                <div class="input-box">
                                    <div class="input">
                                        <select name="layout">
                    <option value="default">Wide</option>
                    <option value="boxed">Boxed</option>
                </select>
                                    </div>
                                </div>
                                <div class="box-title">
                                    Choose Your Orientation
                                </div>
                                <div class="input-box">
                                    <div class="input">
                                        <select name="orientation">
                    <option value="default">Default</option>
                    <option value="rtl">RTL</option>
                </select>
                                    </div>
                                </div>
                                <div class="box-title">
                                    Choose Your Header Style
                                </div>
                                <div class="input-box">
                                    <div class="input">
                                        <select name="header">
                    <option value="fixed">Fixed</option>
                    <option value="default">Default</option>
                </select>
                                    </div>
                                </div>
                                <div class="box-title">
                                    Choose Your Footer Style
                                </div>
                                <div class="input-box">
                                    <div class="input">
                                        <select name="footer">
                    <option value="default">Default</option>
                    <option value="fixed">Fixed</option>
                </select>
                                    </div>
                                </div>
                                <div class="box-title">
                                    Backgrounds for Boxed Version
                                </div>
                                <div class="images boxed-patterns">
                                    <a id="bg_style_1" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/bg.png"></a>
                                    <a id="bg_style_2" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/bg_2.png"></a>
                                    <a id="bg_style_3" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/bg_3.png"></a>
                                    <a id="bg_style_4" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/bg_4.png"></a>
                                    <a id="bg_style_5" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/bg_5.png"></a>
                                </div>
                                <div class="box-title">
                                    5 Predefined Color Schemes
                                </div>
                                <div class="images icons-color">
                                    <a id="light" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img class="active" alt="" src="./Clip-One - Responsive Admin Template_files/lightgrey.png"></a>
                                    <a id="dark" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/darkgrey.png"></a>
                                    <a id="black-and-white" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/blackandwhite.png"></a>
                                    <a id="navy" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/navy.png"></a>
                                    <a id="green" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#"><img alt="" src="./Clip-One - Responsive Admin Template_files/green.png"></a>
                                </div>
                                <div style="height:25px;line-height:25px; text-align: center">
                                    <a class="clear_style" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                Clear Styles
            </a>
                                    <a class="save_style" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                Save Styles
            </a>
                                </div>
                            </div>
                            <div class="style-toggle open">
                                <i class="fa fa-cog fa-spin"></i>
                            </div>
                        </div>
                        <!-- end: STYLE SELECTOR BOX -->
                        <!-- start: PAGE TITLE & BREADCRUMB -->
                        <ol class="breadcrumb">
                            <li>
                                <i class="clip-bars"></i>
                                <a href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    Charts
                                </a>
                            </li>
                            <li class="active">
                                Charts &amp; Graphs
                            </li>
                            <li class="search-box">
                                <form class="sidebar-search">
                                    <div class="form-group">
                                        <input type="text" placeholder="Start Searching..." data-default="130">
                                        <button class="submit">
                                            <i class="clip-search-3"></i>
                                        </button>
                                    </div>
                                </form>
                            </li>
                        </ol>
                        <div class="page-header">
                            <h1>Charts <small>charts &amp; graphs</small></h1>
                        </div>
                        <!-- end: PAGE TITLE & BREADCRUMB -->
                    </div>
                </div>
                <!-- end: PAGE HEADER -->
                <!-- start: PAGE CONTENT -->
                <div class="row">
                    <div class="col-md-12">
                        <!-- start: BASIC CHART PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Basic Chart
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-container">
                                    <div id="placeholder" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="1550" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 450px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-x-axis flot-x1-axis xAxis x1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 310px; top: 432px; left: 32px; text-align: center;">0.0</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 310px; top: 432px; left: 407px; text-align: center;">π/2</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 310px; top: 432px; left: 789px; text-align: center;">π</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 310px; top: 432px; left: 1157px; text-align: center;">3π/2</div></div><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 419px; left: 2px; text-align: right;">-2.000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 367px; left: 2px; text-align: right;">-1.500</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 314px; left: 2px; text-align: right;">-1.000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 262px; left: 2px; text-align: right;">-0.500</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 210px; left: 6px; text-align: right;">0.000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 157px; left: 6px; text-align: right;">0.500</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 105px; left: 6px; text-align: right;">1.000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 52px; left: 6px; text-align: right;">1.500</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 6px; text-align: right;">2.000</div></div></div><canvas class="flot-overlay" width="1550" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 450px;"></canvas><div class="legend"><div style="position: absolute; width: 46px; height: 48px; top: 13px; right: 17px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:13px;right:17px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(237,194,64);overflow:hidden"></div></div></td><td class="legendLabel">sin(x)</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(175,216,248);overflow:hidden"></div></div></td><td class="legendLabel">cos(x)</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(203,75,75);overflow:hidden"></div></div></td><td class="legendLabel">tan(x)</td></tr></tbody></table></div></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: BASIC CHART PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <!-- start: TOGGLING SERIES PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Toggling Series
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-container">
                                    <div id="placeholder2" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="1415" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1415px; height: 450px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-x-axis flot-x1-axis xAxis x1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 33px; text-align: center;">1988</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 184px; text-align: center;">1990</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 334px; text-align: center;">1992</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 485px; text-align: center;">1994</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 636px; text-align: center;">1996</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 786px; text-align: center;">1998</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 937px; text-align: center;">2000</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 1088px; text-align: center;">2002</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 1238px; text-align: center;">2004</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 141px; top: 432px; left: 1389px; text-align: center;">2006</div></div><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 419px; left: 35px; text-align: right;">0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 349px; left: 2px; text-align: right;">100000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 279px; left: 2px; text-align: right;">200000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 210px; left: 2px; text-align: right;">300000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 140px; left: 2px; text-align: right;">400000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 70px; left: 2px; text-align: right;">500000</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 2px; text-align: right;">600000</div></div></div><canvas class="flot-overlay" width="1415" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1415px; height: 450px;"></canvas><div class="legend"><div style="position: absolute; width: 62px; height: 112px; top: 13px; right: 18px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:13px;right:18px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(237,194,64);overflow:hidden"></div></div></td><td class="legendLabel">USA</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(175,216,248);overflow:hidden"></div></div></td><td class="legendLabel">Russia</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(203,75,75);overflow:hidden"></div></div></td><td class="legendLabel">UK</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(77,167,77);overflow:hidden"></div></div></td><td class="legendLabel">Germany</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(148,64,237);overflow:hidden"></div></div></td><td class="legendLabel">Denmark</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(189,155,51);overflow:hidden"></div></div></td><td class="legendLabel">Sweden</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(140,172,198);overflow:hidden"></div></div></td><td class="legendLabel">Norway</td></tr></tbody></table></div></div>
                                    <p id="choices"><label for="idusa" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="usa" checked="checked" id="idusa" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>USA</label><label for="idrussia" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="russia" checked="checked" id="idrussia" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>Russia</label><label for="iduk" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="uk" checked="checked" id="iduk" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>UK</label><label for="idgermany" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="germany" checked="checked" id="idgermany" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>Germany</label><label for="iddenmark" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="denmark" checked="checked" id="iddenmark" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>Denmark</label><label for="idsweden" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="sweden" checked="checked" id="idsweden" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>Sweden</label><label for="idnorway" class="checkbox"><div class="icheckbox_minimal-grey checked" style="position: relative;"><input type="checkbox" name="norway" checked="checked" id="idnorway" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -10%; left: -10%; display: block; width: 120%; height: 120%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>Norway</label></p>
                                </div>
                            </div>
                        </div>
                        <!-- end: TOGGLING SERIES PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <!-- start: INTERACTIVITY PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Interactivity
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-container">
                                    <div id="placeholder3" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="1550" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 450px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-x-axis flot-x1-axis xAxis x1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 73px; text-align: center;">2</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 178px; text-align: center;">4</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 283px; text-align: center;">6</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 387px; text-align: center;">8</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 489px; text-align: center;">10</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 593px; text-align: center;">12</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 698px; text-align: center;">14</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 803px; text-align: center;">16</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 907px; text-align: center;">18</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1012px; text-align: center;">20</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1117px; text-align: center;">22</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1221px; text-align: center;">24</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1326px; text-align: center;">26</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1431px; text-align: center;">28</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 96px; top: 434px; left: 1536px; text-align: center;">30</div></div><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 421px; left: 13px; text-align: right;">0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 389px; left: 6px; text-align: right;">10</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 356px; left: 6px; text-align: right;">20</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 324px; left: 6px; text-align: right;">30</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 291px; left: 6px; text-align: right;">40</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 259px; left: 6px; text-align: right;">50</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 227px; left: 6px; text-align: right;">60</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 194px; left: 6px; text-align: right;">70</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 162px; left: 6px; text-align: right;">80</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 130px; left: 6px; text-align: right;">90</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 97px; left: 0px; text-align: right;">100</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 65px; left: 0px; text-align: right;">110</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 32px; left: 0px; text-align: right;">120</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 0px; text-align: right;">130</div></div></div><canvas class="flot-overlay" width="1550" height="450" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 450px;"></canvas><div class="legend"><div style="position: absolute; width: 82px; height: 32px; top: 13px; right: 13px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:13px;right:13px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(209,38,16);overflow:hidden"></div></div></td><td class="legendLabel">Unique Visits</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(55,183,243);overflow:hidden"></div></div></td><td class="legendLabel">Page Views</td></tr></tbody></table></div></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: INTERACTIVITY PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <!-- start: REAL-TIME PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Real-time
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder4" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="1550" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 300px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 284px; left: 15px; text-align: right;">0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 227px; left: 8px; text-align: right;">20</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 170px; left: 8px; text-align: right;">40</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 114px; left: 8px; text-align: right;">60</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 57px; left: 8px; text-align: right;">80</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 2px; text-align: right;">100</div></div></div><canvas class="flot-overlay" width="1550" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 1550px; height: 300px;"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: REAL-TIME PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <!-- start: CATEGORIES PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Categories
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder5" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-x-axis flot-x1-axis xAxis x1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 41px; text-align: center;">January</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 162px; text-align: center;">February</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 294px; text-align: center;">March</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 423px; text-align: center;">April</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 547px; text-align: center;">May</div><div class="flot-tick-label tickLabel" style="position: absolute; max-width: 124px; top: 282px; left: 670px; text-align: center;">June</div></div><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 269px; left: 9px; text-align: right;">0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 202px; left: 9px; text-align: right;">5</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 135px; left: 2px; text-align: right;">10</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 67px; left: 2px; text-align: right;">15</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 2px; text-align: right;">20</div></div></div><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: CATEGORIES PANEL -->
                    </div>
                    <div class="col-md-6">
                        <!-- start: ANNOTATIONS PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Annotations
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder6" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="flot-text" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; font-size: smaller; color: rgb(84, 84, 84);"><div class="flot-y-axis flot-y1-axis yAxis y1Axis" style="position: absolute; top: 0px; left: 0px; bottom: 0px; right: 0px; display: block;"><div class="flot-tick-label tickLabel" style="position: absolute; top: 284px; left: 2px; text-align: right;">-2.0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 213px; left: 2px; text-align: right;">-1.0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 142px; left: 6px; text-align: right;">0.0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 71px; left: 6px; text-align: right;">1.0</div><div class="flot-tick-label tickLabel" style="position: absolute; top: 0px; left: 6px; text-align: right;">2.0</div></div></div><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="legend"><div style="position: absolute; width: 61px; height: 16px; top: 13px; right: 13px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:13px;right:13px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid #333;overflow:hidden"></div></div></td><td class="legendLabel">Pressure</td></tr></tbody></table></div><div style="position:absolute;left:102px;top:235px;color:#666;font-size:smaller">Warming up</div><div style="position:absolute;left:316px;top:235px;color:#666;font-size:smaller">Actual measurements</div></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: ANNOTATIONS PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <!-- start: DEFAULT PIE PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Default Pie
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder7" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="legend"><div style="position: absolute; width: 54px; height: 48px; top: 5px; right: 5px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:5px;right:5px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(237,194,64);overflow:hidden"></div></div></td><td class="legendLabel">Series1</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(175,216,248);overflow:hidden"></div></div></td><td class="legendLabel">Series2</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(203,75,75);overflow:hidden"></div></div></td><td class="legendLabel">Series3</td></tr></tbody></table></div></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: DEFAULT PIE PANEL -->
                    </div>
                    <div class="col-md-6">
                        <!-- start: LABEL FORMATTER PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Label Formatter
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder8" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 146px; left: 501px; background-color: rgb(237, 194, 64); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel0" style="position: absolute; top: 146px; left: 501px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series1<br>53%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 242px; left: 250px; background-color: rgb(175, 216, 248); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel1" style="position: absolute; top: 242px; left: 250px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series2<br>18%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 41px; left: 233px; background-color: rgb(203, 75, 75); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel2" style="position: absolute; top: 41px; left: 233px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series3<br>29%</div></span></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: LABEL FORMATTER PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <!-- start: LABEL STYLE PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Label Style
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder9" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 142px; left: 464px; background-color: rgb(0, 0, 0); opacity: 0.5;"></div><span class="pieLabel" id="pieLabel0" style="position: absolute; top: 142px; left: 464px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series1<br>53%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 215px; left: 276px; background-color: rgb(0, 0, 0); opacity: 0.5;"></div><span class="pieLabel" id="pieLabel1" style="position: absolute; top: 215px; left: 276px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series2<br>18%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 64px; left: 263px; background-color: rgb(0, 0, 0); opacity: 0.5;"></div><span class="pieLabel" id="pieLabel2" style="position: absolute; top: 64px; left: 263px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series3<br>29%</div></span></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: LABEL STYLE PANEL -->
                    </div>
                    <div class="col-md-6">
                        <!-- start: RECTANGULAR PIE PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Rectangular Pie
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder10" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><span class="pieLabel" id="pieLabel0" style="position: absolute; top: 146px; left: 501px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series1<br>53%</div></span><span class="pieLabel" id="pieLabel1" style="position: absolute; top: 242px; left: 250px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series2<br>18%</div></span><span class="pieLabel" id="pieLabel2" style="position: absolute; top: 41px; left: 233px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series3<br>29%</div></span></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: RECTANGULAR PIE PANEL -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <!-- start: TILTED PIE PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Tilted Pie
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder11" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 146px; left: 651px; background-color: rgb(237, 194, 64); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel0" style="position: absolute; top: 146px; left: 651px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series1<br>53%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 242px; left: 148px; background-color: rgb(175, 216, 248); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel1" style="position: absolute; top: 242px; left: 148px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series2<br>18%</div></span><div class="pieLabelBackground" style="position: absolute; width: 40px; height: 36px; top: 41px; left: 114px; background-color: rgb(203, 75, 75); opacity: 0.8;"></div><span class="pieLabel" id="pieLabel2" style="position: absolute; top: 41px; left: 114px;"><div style="font-size:8pt; text-align:center; padding:2px; color:white;">Series3<br>29%</div></span></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: TILTED PIE PANEL -->
                    </div>
                    <div class="col-md-6">
                        <!-- start: INTERACTIVITY PANEL -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fa fa-external-link-square"></i> Interactivity
                                <div class="panel-tools">
                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                    </a>
                                    <a class="btn btn-xs btn-link panel-config" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#panel-config" data-toggle="modal">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-refresh" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-expand" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-resize-full"></i>
                                    </a>
                                    <a class="btn btn-xs btn-link panel-close" href="http://www.cliptheme.com/preview/cliponeV2/Admin/clip-one-template/clip-one/charts.html#">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="flot-small-container">
                                    <div id="placeholder12" class="flot-placeholder" style="padding: 0px; position: relative;"><canvas class="flot-base" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><canvas class="flot-overlay" width="744" height="300" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 744px; height: 300px;"></canvas><div class="legend"><div style="position: absolute; width: 54px; height: 48px; top: 5px; right: 5px; background-color: rgb(255, 255, 255); opacity: 0.85;"> </div><table style="position:absolute;top:5px;right:5px;;font-size:smaller;color:#545454"><tbody><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(237,194,64);overflow:hidden"></div></div></td><td class="legendLabel">Series1</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(175,216,248);overflow:hidden"></div></div></td><td class="legendLabel">Series2</td></tr><tr><td class="legendColorBox"><div style="border:1px solid #ccc;padding:1px"><div style="width:4px;height:0;border:5px solid rgb(203,75,75);overflow:hidden"></div></div></td><td class="legendLabel">Series3</td></tr></tbody></table></div></div>
                                </div>
                            </div>
                        </div>
                        <!-- end: INTERACTIVITY PANEL -->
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

    <script src="{{ asset('assets/plugins/charts/jquery.flot.js')}}"></script>
    <script src="{{ asset('assets/plugins/charts/jquery.flot.resize.js')}}"></script>
    <script src="{{ asset('assets/plugins/charts/jquery.flot.categories.js')}}"></script>
    <script src="{{ asset('assets/plugins/charts/jquery.flot.pie.js')}}"></script>
    <script src="{{ asset('assets/plugins/charts/charts.js')}}"></script>
@endsection