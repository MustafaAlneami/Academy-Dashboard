<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo $page_title; ?>
                    <a href="<?php echo site_url('admin/sell_code_form/add_sell_code'); ?>" class="btn btn-outline-primary btn-rounded alignToTitle"><i class="mdi mdi-plus"></i><?php echo get_phrase('add_new_sell_code'); ?></a>
                </h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3 header-title"><?php echo get_phrase('sell_codes'); ?></h4>
                <div class="table-responsive-sm mt-4">
                    <table id="basic-datatable" class="table table-striped table-centered mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?php echo get_phrase('code'); ?></th>
                                <th><?php echo get_phrase('amount'); ?></th>
                                <th><?php echo get_phrase('used_by'); ?></th>
                                <th><?php echo get_phrase('created_at'); ?></th>
                                <th><?php echo get_phrase('expiry_date'); ?></th>
                                <th><?php echo get_phrase('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($sell_codes->result_array() as $key => $sell_code) : ?>
                                <tr>
                                    <td><?php echo $key + 1; ?></td>
                                    <td><strong><?php echo $sell_code['code']; ?></strong></td>
                                    <td><strong><?php echo $sell_code['amount']; ?></strong></td>
                                    <td><?php echo $sell_code['used_by'] ?? 'غير مستخدم'; ?></td>
                                    <td><?php echo date('D, d-M-Y', $sell_code['created_at']); ?></td>
                                    <td><?php echo date('D, d-M-Y', $sell_code['expiry_date']); ?></td>
                                    <td>
                                        <div class="dropright dropright">
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-rounded btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <!-- <li><a class="dropdown-item" href="<?php echo site_url('admin/sell_code_form/edit_sell_code/' . $sell_code['id']) ?>"><?php echo get_phrase('edit'); ?></a></li> -->
                                                <li><a class="dropdown-item" href="#" onclick="confirm_modal('<?php echo site_url('admin/sell_codes/delete/' . $sell_code['id']); ?>');"><?php echo get_phrase('delete'); ?></a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>