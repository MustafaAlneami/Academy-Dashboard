<!-- start page title -->
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo $page_title; ?>
                    <a href="<?php echo site_url('admin/sliders'); ?>" class="btn btn-outline-primary btn-rounded alignToTitle"><?php echo get_phrase('back_to_sliders'); ?></a>
                </h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<div class="row justify-content-center">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body">
                <div class="col-lg-12">
                    <h4 class="mb-3 header-title"><?php echo get_phrase('slider_edit_form'); ?></h4>

                    <form class="required-form" action="<?php echo site_url('admin/sliders/edit/' . $slider['id']); ?>" method="post" enctype="multipart/form-data">

                        <div class="form-group">
                            <label for="title"><?php echo get_phrase('slider_title'); ?></label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $slider['title']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="description"><?php echo get_phrase('description'); ?></label>
                            <div class="input-group">
                                <input type="text" name="description" id="description" class="form-control" value="<?php echo $slider['description']; ?>">
                            </div>
                        </div>

                        <div class="form-group" id="thumbnail-picker-area">
                            <label><?php echo get_phrase('slider_thumbnail'); ?> <small>(<?php echo get_phrase('the_image_size_should_be'); ?>: 400 X 255)</small> </label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="slider_thumbnail" name="slider_thumbnail" accept="image/*" onchange="changeTitleOfImageUploader(this)">
                                    <label class="custom-file-label" for="slider_thumbnail"><?php echo get_phrase('choose_thumbnail'); ?></label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary"><?php echo get_phrase("submit"); ?></button>
                    </form>
                </div>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>