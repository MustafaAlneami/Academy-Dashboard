<!-- start page title -->
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo get_phrase('add_new_sell_code'); ?></h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<div class="row justify-content-center">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body">
                <div class="col-lg-12">
                    <h4 class="mb-3 header-title"><?php echo get_phrase('إضافة مجموعة أكواد'); ?></h4>

                    <form id="form2" class="required-form" action="<?php echo site_url('admin/sell_codes/add_bulk'); ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="code"><?php echo get_phrase('code'); ?><span class="required">*</span><small>(سيتم إضافة محرفين إضافيين لهذا الكود)</small></label>
                            <div class="input-group">
                                <input form="form2" type="text" class="form-control" id="code2" name="code" required>
                                <div class="input-group-append">
                                    <button form="form2" type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo get_phrase('generate_a_random_coupon_code'); ?>" onclick="generateARandomCouponCode2()"><i class="mdi mdi-sync"></i> <?php echo get_phrase('generate_random'); ?></button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="amount"><?php echo get_phrase('amount'); ?><span class="required">*</span></label>
                            <input form="form2" type="text" class="form-control" id="amount" name="amount" required>
                        </div>

                        <div class="form-group">
                            <label for="count"><?php echo get_phrase('عدد الأكواد'); ?><span class="required">*</span></label>
                            <input form="form2" type="number" class="form-control" id="count" name="count" min="1" max="100" value="1" required>
                        </div>

                        <div class="form-group">
                            <label for="expiry_date"><?php echo get_phrase('expiry_date'); ?><span class="required">*</span></label>
                            <input form="form2" type="text" name="expiry_date" class="form-control date" id="expiry_date" data-toggle="date-picker" data-single-date-picker="true">
                        </div>

                        <button type="button" form="form2" class="btn btn-primary" onclick="checkRequiredFields()"><?php echo get_phrase("submit"); ?></button>
                    </form>
                </div>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>
<script>
    function generateARandomCouponCode() {
        var randomCouponCode;
        randomCouponCode = randomString(5);
        var timestamp = Date.now().toString();
        $('#code').val(randomCouponCode + timestamp.substr(8, 13));
    }

    function generateARandomCouponCode2() {
        var randomCouponCode;
        randomCouponCode = randomString(5);
        var timestamp = Date.now().toString();
        $('#code2').val(randomCouponCode + timestamp.substr(8, 13));
    }

    function randomString(len) {
        var p = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return [...Array(len)].reduce(a => a + p[~~(Math.random() * p.length)], '');
    }
</script>