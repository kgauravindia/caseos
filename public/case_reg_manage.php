<?php require_once("../system/all_header.php"); 
        $table_name = "case_reg";
        $btn_list = ['btn_next_date_sms', 'btn_case_view'];
        $res= create_server_table($table_name);

        ?>

	<main class="content">
		<div class="container-fluid p-0">

			<h1 class="h3 mb-3"><?= add_space($table_name) ?></h1>

			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h5 class="card-title mb-0">All <?= add_space($table_name) ?> <?= btn_add($table_name) ?>

                            <span class="float-end">
                            <div class="float-end">
								<button class="btn btn-warning btn-sm"> <input type="checkbox" title="select All" id="selectAll" class="btn btn-dark btn-sm"> </button>
								<button type="button" class="btn btn-success btn-sm" id="bulk_sms_btn" title="Send SMS to Selected Cases"><i class="fa fa-envelope"></i> Send SMS</button>
								<?= btn_remove_multiple($table_name) ?>
								<?= btn_delete_multiple($table_name) ?>
						
								<button class="btn btn-primary btn-sm my-1"   title="Show /Hide Columns" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fa fa-columns"></i></button>
								<button class="btn btn-info btn-sm" title="Download XLS" onclick="exportxls()"> <i class="fa fa-file-excel"></i> </button>
							</div>
                            </span>
							</h5>
						</div>
						<div class="card-body">
                            <?php
							
                            echo $res["html"]; 
                            
                            ?>
						</div>
					</div>
				</div>
			</div>

		</div>
	</main>

        <!-- Send SMS & Email Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Send SMS and Email</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="next_date_sms" method="post" id="insert_frm">
                            <input type="hidden" name="case_id" id="case_id">
                            <div class="mb-3">
                                <label for="next_date" class="form-label">Next Date</label>
                                <input type="date" class="form-control" name="next_date" id="next_date" readonly required>
                            </div>
                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile</label>
                                <input type="number" class="form-control" name="mobile" id="mobile" placeholder="Mobile" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Email" readonly>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="insert_btn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
<?php 
require_once("../system/footer.php"); ?>
        <script>
        $(document).on('click', '.btn_cal', function () {
            var cid = $(this).data('id');
            var next_date = $(this).data('next_date');
            var mobile = $(this).data('mobile');
            var email = $(this).data('email');
            $("#case_id").val(cid);
            $("#next_date").val(next_date || '');
            $("#mobile").val(mobile || '');
            $("#email").val(email || '');
            $('#myModal').modal('show');
        });

        $(document).on('click', '#bulk_sms_btn', function () {
            var checked = $('.chk:checked');
            if (checked.length === 0) {
                notyf("Please select at least one case to send SMS.", "error");
                return;
            }
            if (checked.length === 1) {
                var rowData = checked.first().data('json') || {};
                $("#case_id").val(checked.first().val());
                $("#next_date").val(rowData.next_date || '');
                $("#mobile").val(rowData.mobile || '');
                $("#email").val(rowData.email || '');
                $('#myModal').modal('show');
                return;
            }
            var ids = [];
            checked.each(function () {
                ids.push($(this).val());
            });
            bootbox.confirm({
                message: "Send Next Date SMS & Email to <b>" + ids.length + "</b> selected case(s)?",
                buttons: {
                    confirm: { label: '<i class="fa fa-envelope"></i> Send SMS', className: 'btn-success' },
                    cancel: { label: 'Cancel', className: 'btn-secondary' }
                },
                callback: function (result) {
                    if (result) {
                        $.ajax({
                            type: 'POST',
                            url: master_url + 'bulk_next_date_sms',
                            data: { case_ids: ids },
                            success: function (data) {
                                var obj = JSON.parse(data);
                                notyf(obj.msg, obj.status);
                            }
                        });
                    }
                }
            });
        });
        </script>