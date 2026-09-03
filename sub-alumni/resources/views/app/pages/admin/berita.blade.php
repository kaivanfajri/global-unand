@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Berita</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Berita</li>
                        </ol>
                    </div>
                    <ul class="nav nav-tabs page-header-tab">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#Library-all">List View</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Library-add">Add</a></li>
                        <li class="nav-item"><a class="nav-link" id="Library-tab-Boot" data-toggle="tab"
                                href="#Library-add-Boot">Add Bootstrap Style</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Library-all">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Subject</th>
                                                <th>Department</th>
                                                <th>Year</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Management Basics</td>
                                                <td>Designing</td>
                                                <td>Architecture</td>
                                                <td>Second Year</td>
                                                <td>CD</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Java Black Book</td>
                                                <td>Graphics</td>
                                                <td>MBA</td>
                                                <td>Third Year</td>
                                                <td>DVD</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Parallel Computing</td>
                                                <td>Politics</td>
                                                <td>Architecture</td>
                                                <td>Third Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Networking</td>
                                                <td>Computer</td>
                                                <td>MBA</td>
                                                <td>Last Year</td>
                                                <td>Newspaper</td>
                                                <td>In Stock</td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Web Programming</td>
                                                <td>Mechanics</td>
                                                <td>Computer</td>
                                                <td>Third Year</td>
                                                <td>Book</td>
                                                <td>In Stock</td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>Designing</td>
                                                <td>Mechanics</td>
                                                <td>Computer</td>
                                                <td>Third Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>Mechanics</td>
                                                <td>Computer</td>
                                                <td>Computer Engineering</td>
                                                <td>Second Year</td>
                                                <td>DVD</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>Computer Fundamental</td>
                                                <td>Animation</td>
                                                <td>Mechanical</td>
                                                <td>Third Year</td>
                                                <td>CD</td>
                                                <td>In Stock</td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>Time History</td>
                                                <td>Management</td>
                                                <td>Mechanical</td>
                                                <td>Third Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>10</td>
                                                <td>Politics</td>
                                                <td>Designing</td>
                                                <td>Mechanical</td>
                                                <td>Second Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>Designing</td>
                                                <td>Mechanics</td>
                                                <td>Computer</td>
                                                <td>Third Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td>Mechanics</td>
                                                <td>Computer</td>
                                                <td>Computer Engineering</td>
                                                <td>Second Year</td>
                                                <td>DVD</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>13</td>
                                                <td>Computer Fundamental</td>
                                                <td>Animation</td>
                                                <td>Mechanical</td>
                                                <td>Third Year</td>
                                                <td>CD</td>
                                                <td>In Stock</td>
                                            </tr>
                                            <tr>
                                                <td>14</td>
                                                <td>Time History</td>
                                                <td>Management</td>
                                                <td>Mechanical</td>
                                                <td>Third Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                            <tr>
                                                <td>15</td>
                                                <td>Politics</td>
                                                <td>Designing</td>
                                                <td>Mechanical</td>
                                                <td>Second Year</td>
                                                <td>Newspaper</td>
                                                <td>Out of Stock</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="Library-add">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Add Library</h3>
                                <div class="card-options ">
                                    <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                            class="fe fe-chevron-up"></i></a>
                                    <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                            class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Enter Title"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Enter Subject"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Department"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Enter Type"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Enter Year"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="text" value="" placeholder="Enter Status"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <button class="btn btn-primary btn-lg btn-simple">Add Library</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="Library-add-Boot">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Add Library</h3>
                                <div class="card-options ">
                                    <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                            class="fe fe-chevron-up"></i></a>
                                    <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                            class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <form class="card-body">
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Title <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Subject <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <select class="form-control input-height" name="sub">
                                            <option value="">Select...</option>
                                            <option value="Category 1">Mathematics</option>
                                            <option value="Category 2">Science</option>
                                            <option value="Category 3">Software</option>
                                            <option value="Category 3">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Purchase Date <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <input data-provide="datepicker" data-date-autoclose="true" class="form-control"
                                            placeholder="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Auther Name <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Publisher <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Price <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Department <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <select class="form-control input-height" name="departmnt">
                                            <option value="">Select...</option>
                                            <option value="Category 1">Mathematics</option>
                                            <option value="Category 2">Engineering</option>
                                            <option value="Category 3">Science</option>
                                            <option value="Category 3">M.B.A.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Asset Type <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <select class="form-control input-height" name="assttype">
                                            <option value="">Select...</option>
                                            <option value="Category 1">Book</option>
                                            <option value="Category 2">CD</option>
                                            <option value="Category 3">DVD</option>
                                            <option value="Category 3">NewsPaper</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Asset Details <span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-7">
                                        <textarea rows="4" class="form-control no-resize" placeholder="Please type what you want..."></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label"></label>
                                    <div class="col-md-7">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="submit" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script>
        $(function() {
            'use strict';

            $('.js-basic-example').DataTable();

            //Exportable table
            $('.js-exportable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            /* Formatting function for row details - modify as you need */
            function format(d) {
                // `d` is the original data object for the row
                return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
                    '<tr>' +
                    '<td>Full name:</td>' +
                    '<td>' + d.name + '</td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>Extension number:</td>' +
                    '<td>' + d.extn + '</td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>Extra info:</td>' +
                    '<td>And any further details here (images etc)...</td>' +
                    '</tr>' +
                    '</table>';
            }

            $(document).ready(function() {
                var table = $('#example').DataTable({
                    "ajax": "assets/data/objects.txt",
                    "columns": [{
                            "className": 'details-control',
                            "orderable": false,
                            "data": null,
                            "defaultContent": ''
                        },
                        {
                            "data": "name"
                        },
                        {
                            "data": "position"
                        },
                        {
                            "data": "office"
                        },
                        {
                            "data": "salary"
                        }
                    ],
                    "order": [
                        [1, 'asc']
                    ]
                });

                // Add event listener for opening and closing details
                $('#example tbody').on('click', 'td.details-control', function() {
                    var tr = $(this).closest('tr');
                    var row = table.row(tr);

                    if (row.child.isShown()) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        // Open this row
                        row.child(format(row.data())).show();
                        tr.addClass('shown');
                    }
                });
            });

            // Add row into table
            var addRowTable = {
                options: {
                    addButton: "#addToTable",
                    table: "#addrowExample",
                    dialog: {}
                },
                initialize: function() {
                    this.setVars().build().events()
                },
                setVars: function() {
                    return this.$table = $(this.options.table), this.$addButton = $(this.options.addButton),
                        this.dialog = {}, this.dialog.$wrapper = $(this.options.dialog.wrapper), this.dialog
                        .$cancel = $(this.options.dialog.cancelButton), this.dialog.$confirm = $(this
                            .options.dialog.confirmButton), this
                },
                build: function() {
                    return this.datatable = this.$table.DataTable({
                        aoColumns: [null, null, null, {
                            bSortable: !1
                        }],
                    }), window.dt = this.datatable, this
                },
                events: function() {
                    var object = this;
                    return this.$table.on("click", "button.button-save", function(e) {
                        e.preventDefault(), object.rowSave($(this).closest("tr"))
                    }).on("click", "button.button-discard", function(e) {
                        e.preventDefault(), object.rowCancel($(this).closest("tr"))
                    }).on("click", "button.button-edit", function(e) {
                        e.preventDefault(), object.rowEdit($(this).closest("tr"))
                    }).on("click", "button.button-remove", function(e) {
                        e.preventDefault();
                        var $row = $(this).closest("tr");
                        swal({
                            title: "Are you sure?",
                            text: "You will not be able to recover this imaginary file!",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#dc3545",
                            confirmButtonText: "Yes, delete it!",
                            closeOnConfirm: false
                        }, function() {
                            object.rowRemove($row)
                            swal("Deleted!", "Your imaginary file has been deleted.",
                                "success");
                        });
                    }), this.$addButton.on("click", function(e) {
                        e.preventDefault(), object.rowAdd()
                    }), this.dialog.$cancel.on("click", function(e) {
                        e.preventDefault(), $.magnificPopup.close()
                    }), this
                },
                rowAdd: function() {
                    this.$addButton.attr({
                        disabled: "disabled"
                    });
                    var actions, data, $row;
                    actions = [
                            '<button class="btn btn-sm btn-icon btn-pure btn-default on-editing button-save" data-toggle="tooltip" data-original-title="Save" hidden><i class="icon-drawer" aria-hidden="true"></i></button>',
                            '<button class="btn btn-sm btn-icon btn-pure btn-default on-editing button-discard" data-toggle="tooltip" data-original-title="Discard" hidden><i class="icon-close" aria-hidden="true"></i></button>',
                            '<button class="btn btn-sm btn-icon btn-pure btn-default on-default button-edit" data-toggle="tooltip" data-original-title="Edit"><i class="icon-pencil" aria-hidden="true"></i></button>',
                            '<button class="btn btn-sm btn-icon btn-pure btn-default on-default button-remove" data-toggle="tooltip" data-original-title="Remove"><i class="icon-trash" aria-hidden="true"></i></button>'
                        ].join(" "), data = this.datatable.row.add(["", "", "", actions]), ($row = this
                            .datatable.row(data[0]).nodes().to$()).addClass("adding").find("td:last")
                        .addClass("actions"), this.rowEdit($row), this.datatable.order([0, "asc"]).draw()
                },
                rowCancel: function($row) {
                    var $actions, data;
                    $row.hasClass("adding") ? this.rowRemove($row) : (($actions = $row.find("td.actions"))
                        .find(".button-discard").tooltip("hide"), $actions.get(0) && this
                        .rowSetActionsDefault($row), data = this.datatable.row($row.get(0)).data(), this
                        .datatable.row($row.get(0)).data(data), this.handleTooltip($row), this.datatable
                        .draw())
                },
                rowEdit: function($row) {
                    var data, object = this;
                    data = this.datatable.row($row.get(0)).data(), $row.children("td").each(function(i) {
                        var $this = $(this);
                        $this.hasClass("actions") ? object.rowSetActionsEditing($row) : $this.html(
                            '<input type="text" class="form-control input-block" value="' +
                            data[i] + '"/>')
                    })
                },
                rowSave: function($row) {
                    var $actions, object = this,
                        values = [];
                    $row.hasClass("adding") && (this.$addButton.removeAttr("disabled"), $row.removeClass(
                            "adding")), values = $row.find("td").map(function() {
                            var $this = $(this);
                            return $this.hasClass("actions") ? (object.rowSetActionsDefault($row),
                                object.datatable.cell(this).data()) : $.trim($this.find("input")
                                .val())
                        }), ($actions = $row.find("td.actions")).find(".button-save").tooltip("hide"),
                        $actions.get(0) && this.rowSetActionsDefault($row), this.datatable.row($row.get(0))
                        .data(values), this.handleTooltip($row), this.datatable.draw()
                },
                rowRemove: function($row) {
                    $row.hasClass("adding") && this.$addButton.removeAttr("disabled"), this.datatable.row(
                        $row.get(0)).remove().draw()
                },
                rowSetActionsEditing: function($row) {
                    $row.find(".on-editing").removeAttr("hidden"), $row.find(".on-default").attr("hidden", !
                        0)
                },
                rowSetActionsDefault: function($row) {
                    $row.find(".on-editing").attr("hidden", !0), $row.find(".on-default").removeAttr(
                        "hidden")
                },
                handleTooltip: function($row) {
                    $row.find('[data-toggle="tooltip"]').tooltip()
                }
            };

            $(function() {
                addRowTable.initialize()
            })
        });
    </script>
@endsection
