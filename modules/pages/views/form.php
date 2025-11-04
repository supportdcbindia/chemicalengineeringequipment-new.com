<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Page Banner:*</label>
                    <input type="file" name="image_1" class="form-control" accept="image/*" />
                    <?php if ($objPages->getImage_1()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/pages/image/<?php echo $objPages->getImage_1(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image_1" class="form-control" value="<?php echo $objPages->getImage_1(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" value="<?php echo $objPages->getTitle(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Banner Title: * &nbsp;</label>
                    <input type="text" name="sub_title" value="<?php echo $objPages->getSub_title(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Page Body: * &nbsp;</label>
                    <textarea type="textarea" name="desc_1" class="form-control"><?php echo $objPages->getDesc_1(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Slug: * &nbsp;</label>
                    <input type="text" name="slug" value="<?php echo $objPages->getSlug(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Seo Title: * &nbsp;</label>
                    <input type="text" name="seo_title" value="<?php echo $objPages->getSeo_title(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Seo Description: * &nbsp;</label>
                    <textarea type="textarea" name="seo_keyword" class="form-control"><?php echo $objPages->getSeo_keyword(); ?></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Banner Video URL: * &nbsp;</label>
                    <input type="text" name="banner_video_url" value="<?php echo $objPages->getBanner_video_url(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Banner Html: * &nbsp;</label>
                    <textarea type="textarea" name="banner_html" class="form-control"><?php echo $objPages->getBanner_html(); ?></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Page class: * &nbsp;</label>
                    <input type="text" name="page_class" value="<?php echo $objPages->getPage_class(); ?>" class="form-control" />
                </div>
            </div>
        </div>

</div>
<div class="form-group mb-3">
    <input type="submit" value="<?php echo (($objPages->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
    <a href="<?php echo Redirect::getLink("pages", "back", "list"); ?>" class="btn btn-default">Back</a>
</div>
</form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                title: "required",
                sub_title: "required",
                desc_1: "required",
                slug: "required",
                seo_title: "required",
                seo_keyword: "required",
                banner_video_url: "required",
                banner_html: "required",
                page_class: "required"

            },
            messages: {
                // image:"Please selected Image",

                title: "Please enter Title",
                sub_title: "Please enter Sub Title",
                desc_1: "Please enter Desc",
                slug: "Please enter Slug",
                seo_title: "Please enter Seo Title",
                seo_keyword: "Please enter Seo Keyword",
                banner_video_url: "Please enter Banner Video URL",
                banner_html: "Please enter Banner Html",
                page_class: "Please enter Page Class"

            },
        });
    });
</script>