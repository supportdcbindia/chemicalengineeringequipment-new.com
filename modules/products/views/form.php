<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Category:*</label>
                    <?php
               
                $objProduct_categories = Factory::getProduct_categories();
                $Product_categoriesList = $objProduct_categories->getProduct_categoriesList();
                    ?>

                    <?php $objProductcat = json_decode($objProducts->getCategory()); 
                    ?>
                    <select class="form-control select2 select2-hidden-accessible" multiple="" style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" name="category[]">
                        <?php foreach ($Product_categoriesList as $Product_categories) { ?>
                            <option value="<?php echo $Product_categories['id'];  ?>" data-select2-id="1" <?php echo (!empty($objProductcat) && in_array($Product_categories['id'], $objProductcat) ? 'selected' : ''); ?>><?php echo $Product_categories['name'];  ?></option>
                        <?php } ?>

                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Endproduct:*</label>
                    <?php
                 $objEnd_products = Factory::getEnd_products();
                 $end_productsList = $objEnd_products->getEnd_productsList();
                    ?>

                    <?php $end_pro = json_decode($objProducts->getEndproduct()); 
                    ?>
                    <select class="form-control select2 select2-hidden-accessible" multiple="" style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" name="endproduct[]">
                        <?php foreach ($end_productsList as $End_products) { ?>
                            <option value="<?php echo $End_products['id'];  ?>" data-select2-id="1" <?php echo (!empty($end_pro) && in_array($End_products['id'], $end_pro) ? 'selected' : ''); ?>><?php echo $End_products['name'];  ?></option>
                        <?php } ?>

                    </select>
                </div>
            </div>
          
            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Machineseries:*</label>
                    <?php
                        $objMachine_series = Factory::getMachine_series();
                         $machine_seriesList = $objMachine_series->getMachine_seriesList();
                    ?>

                    <?php 
                    $machinseries = json_decode($objProducts->getMachineseries()); 
                    ?>
                    <select class="form-control select2 select2-hidden-accessible" multiple="" style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" name="machineseries[]">
                        <?php foreach ($machine_seriesList as $Machine_series) { ?>
                            <option value="<?php echo $Machine_series['id'];  ?>" data-select2-id="1" <?php echo ( !empty($machinseries) && in_array($Machine_series['id'], $machinseries) ? 'selected' : ''); ?>><?php echo $Machine_series['name'];  ?></option>
                        <?php } ?>

                    </select>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Unitwisefeatures:*</label>
                    <?php
                    $objUnit_wise_features = Factory::getUnit_wise_features();
                    $unit_wise_featuresList = $objUnit_wise_features->getUnit_wise_featuresList();
                    ?>

                    <?php 
                        $unit_wise_features_saved = json_decode($objProducts->getUnitwisefeatures()); 
                    ?>
                    <select class="form-control select2 select2-hidden-accessible" multiple="" style="width: 100%;" data-select2-id="1" tabindex="-1" aria-hidden="true" name="unitwisefeatures[]">
                        <?php foreach ($unit_wise_featuresList as $Unit_wise_features) { ?>
                            <option value="<?php echo $Unit_wise_features['id'];  ?>" data-select2-id="<?php echo $Unit_wise_features['id'];  ?>" 
                            <?php echo (!empty($unit_wise_features_saved) && in_array($Unit_wise_features['id'], $unit_wise_features_saved) ? 'selected' : ''); ?> >
                            <?php echo $Unit_wise_features['name'];  ?>
                        </option>
                        <?php } ?>

                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name: * &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objProducts->getName();
                                                            ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objProducts->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/products/image/<?php echo $objProducts->getImage();
                                                                ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objProducts->getImage();
                                                                                        ?>" />
                    <?php } ?>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Textarea for Image: * &nbsp;</label>
                    <textarea type="textarea" name="imagehtml" class="form-control"><?php echo $objProducts->getImagehtml();
                                                                                    ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Highlight: * &nbsp;</label>
                    <input type="text" name="imagehighlight" value="<?php echo $objProducts->getImagehighlight();
                                                                    ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Description: * &nbsp;</label>
                    <textarea type="textarea" name="description" class="form-control"><?php echo $objProducts->getDescription();
                                                                                        ?></textarea>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Brochure:*</label>
                    <input type="file" name="brochure" class="form-control" accept="image/*" />
                    <?php if ($objProducts->getId() != "" && $objProducts->getBrochure() != "") { ?>
                        <a href="../upload/products/brochure/<?php echo $objProducts->getBrochure();  ?>" target="blank" style="font-size: 15px;
                         border-bottom: 1px solid #347dc0;"><?php echo $objProducts->getBrochure();?></a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Ideal For: * &nbsp;</label>
                    <input type="text" name="idealfor" value="<?php echo $objProducts->getIdealfor();
                                                                ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Advantages: * &nbsp;</label>
                    <input type="text" name="advantages" value="<?php echo $objProducts->getAdvantages();
                                                                ?>" class="form-control" />
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Video URL: * &nbsp;</label>
                    <input type="text" name="videourl" value="<?php echo $objProducts->getVideourl();
                                                                ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Upgrade: * &nbsp;</label>
                    <input type="text" name="upgrade" value="<?php echo $objProducts->getUpgrade();
                                                                ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Video Thumb:*</label>
                    <input type="file" name="videothumb" class="form-control" accept="image/*" />
                    <?php if ($objProducts->getVideothumb()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/products/videothumb/<?php echo $objProducts->getVideothumb();
                                                                    ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="videothumb" class="form-control" value="<?php echo $objProducts->getVideothumb();
                                                                                            ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>


        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Tech Specification: * &nbsp;</label>
                    <textarea type="textarea" name="specification" class="form-control"><?php echo $objProducts->getSpecification();
                                                                                        ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Slug: * &nbsp;</label>
                    <input type="text" name="slug" value="<?php echo $objProducts->getSlug();
                                                            ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Meta Title: * &nbsp;</label>
                    <input type="text" name="meta_title" value="<?php echo $objProducts->getMeta_title();
                                                                ?>" class="form-control" />
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Meta Description: * &nbsp;</label>
                    <textarea type="textarea" name="meta_description" class="form-control"><?php echo $objProducts->getMeta_description();
                                                                                            ?></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Small image:*</label>
                    <input type="file" name="small_image" class="form-control" accept="image/*" />
                    <?php if ($objProducts->getSmall_image()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/products/small_image/<?php echo $objProducts->getSmall_image();
                                                                        ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="small_image" class="form-control" value="<?php echo $objProducts->getSmall_image();
                                                                                            ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Image Alt Text: * &nbsp;</label>
                    <input type="text" name="image_alt_text" value="<?php echo $objProducts->getImage_alt_text();
                                                                    ?>" class="form-control" />
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objProducts->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("products", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2()
        $('#form').validate({
            rules: {
                category: "required",
                endproduct: "required",
                machineseries: "required",
                unitwisefeatures: "required",
                name: "required",
                imagehtml: "required",
                imagehighlight: "required",
                advantages: "required",
                upgrade: "required",
                videourl: "required",
                description: "required",
                idealfor: "required",
                specification: "required",
                slug: "required",
                meta_title: "required",
                meta_description: "required",
                tmp_sort: "required",
                image_alt_text: "required"
            },
            messages: {
                category: "Please select Category",
                endproduct: "Please select Endproduct",
                machineseries: "Please select Machineseries",
                unitwisefeatures: "Please select Unitwisefeatures",
                name: "Please enter Name",
                imagehtml: "Please enter Image Html",
                imagehighlight: "Please enter Image Highlight",
                advantages: "Please enter Advantages",
                upgrade: "Please enter Upgrade",
                videourl: "Please enter Video URL",
                description: "Please enter Description",
                idealfor: "Please enter Idealfor",
                specification: "Please enter Specification",
                slug: "Please enter Slug",
                meta_title: "Please enter Meta Title",
                meta_description: "Please enter Meta Description",
                tmp_sort: "Please enter Tmp Sort",
                image_alt_text: "Please enter Image Alt Text"
            },
        });
    });
</script>