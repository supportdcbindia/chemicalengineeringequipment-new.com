<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Exhibition: * &nbsp;</label>
                    <input type="text" name="exhibition" value="<?php echo $objExhibitions->getExhibition(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Company Name: * &nbsp;</label>
                    <input type="text" name="company_name" value="<?php echo $objExhibitions->getCompany_name(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">First Name: * &nbsp;</label>
                    <input type="text" name="first_name" value="<?php echo $objExhibitions->getFirst_name(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Last Name: * &nbsp;</label>
                    <input type="text" name="last_name" value="<?php echo $objExhibitions->getLast_name(); ?>" class="form-control" />
                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Address: * &nbsp;</label>
                    <input type="text" name="address" value="<?php echo $objExhibitions->getAddress(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">City: * &nbsp;</label>
                    <input type="text" name="city" value="<?php echo $objExhibitions->getCity(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">State: * &nbsp;</label>
                    <input type="text" name="state" value="<?php echo $objExhibitions->getState(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Zip: * &nbsp;</label>
                    <input type="text" name="zip" value="<?php echo $objExhibitions->getZip(); ?>" class="form-control" />
                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Country: * &nbsp;</label>
                    <input type="text" name="country" value="<?php echo $objExhibitions->getCountry(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Code: * &nbsp;</label>
                    <input type="text" name="code" value="<?php echo $objExhibitions->getCode(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Phone: * &nbsp;</label>
                    <input type="text" name="phone" value="<?php echo $objExhibitions->getPhone(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Mobile: * &nbsp;</label>
                    <input type="text" name="mobile" value="<?php echo $objExhibitions->getMobile(); ?>" class="form-control" />
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Email: * &nbsp;</label>
                    <input type="email" name="email" value="<?php echo $objExhibitions->getEmail(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Interested Products</label>

                    <?php $interested_products = json_decode($objExhibitions->getInterested_products()); ?>
                    <select class="form-control select2 select2-hidden-accessible" multiple="" style="width: 100%;" data-select2-id="7" tabindex="-1" aria-hidden="true" name="interested_products[]">
                        <option value="Fully Automatic Exercise Book Machine" data-select2-id="1" <?php echo (!empty($interested_products) && !empty($interested_products) && in_array("Fully Automatic Exercise Book Machine", $interested_products) ? 'selected' : ''); ?>>Fully Exercise Book Machine</option>
                        <option value="Automatic Exercise Book Machine" data-select2-id="2" <?php echo (!empty($interested_products) && in_array("Automatic Exercise Book Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Exercise Book Machine</option>
                        <option value="Automatic Exercise Book Machine fromReel to Pile" data-select2-id="3" <?php echo (!empty($interested_products) && in_array("Automatic Exercise Book Machine fromReel to Pile", $interested_products) ? 'selected' : ''); ?>>Automatic Exercise Book Machine fromReel to Pile</option>
                        <option value="Automatic Filler Paper Machine" data-select2-id="4" <?php echo (!empty($interested_products) && in_array("AAutomatic Filler Paper Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Filler Paper Machine</option>
                        <option value="Automatic Book Production Line forCentral Sewn Books" data-select2-id="5" <?php echo (!empty($interested_products) && in_array("Automatic Book Production Line forCentral Sewn Books", $interested_products) ? 'selected' : ''); ?>>Automatic Book Production Line forCentral Sewn
                            Books</option>
                        <option value="Automatic Exercise Book BindingMachine" data-select2-id="6" <?php echo (!empty($interested_products) && in_array("Automatic Exercise Book Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Exercise Book BindingMachine</option>
                        <option value="Automatic Book Binding Machine" data-select2-id="7" <?php echo (!empty($interested_products) && in_array("Automatic Book Binding Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Book Binding Machine</option>
                        <option value="Automatic Book Binding Line forCentral Sewn Books" data-select2-id="8" <?php echo (!empty($interested_products) && in_array("Automatic Book Binding Line forCentral Sewn Books", $interested_products) ? 'selected' : ''); ?>>Automatic Book Binding Line forCentral Sewn Books</option>
                        <option value="Automatic Reel to Sheet Ruling/FlexoPrinting Machine" data-select2-id="9" <?php echo (!empty($interested_products) && in_array("Automatic Reel to Sheet Ruling/FlexoPrinting Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Reel to Sheet Ruling/FlexoPrinting
                            Machine</option>
                        <option value="Automatic Book Cutting Machine" data-select2-id="10" <?php echo (!empty($interested_products) && in_array("Automatic Exercise Book Machine", $interested_products) ? 'selected' : ''); ?>>Automatic Book Cutting Machine</option>
                        <option value="Cut Size Sheeter" data-select2-id="11" <?php echo (!empty($interested_products) && in_array("Cut Size Sheeter", $interested_products) ? 'selected' : ''); ?>>Cut Size Sheeter</option>
                        <option value="Folio Size Ream Wrapping Machine" data-select2-id="12" <?php echo (!empty($interested_products) && in_array("Folio Size Ream Wrapping Machine", $interested_products) ? 'selected' : ''); ?>>Folio Size Ream Wrapping Machine</option>
                        <option value="Cut Size Ream Wrapping Machine" data-select2-id="13" <?php echo (!empty($interested_products) && in_array("Cut Size Ream Wrapping Machine", $interested_products) ? 'selected' : ''); ?>>Cut Size Ream Wrapping Machine</option>
                        <option value="Shrink Wrapping Machine" data-select2-id="14" <?php echo (!empty($interested_products) && in_array("Shrink Wrapping Machine", $interested_products) ? 'selected' : ''); ?>>Shrink Wrapping Machine</option>
                        <option value="Auto Splicer" data-select2-id="15" <?php echo (!empty($interested_products) && in_array("Auto Splicer", $interested_products) ? 'selected' : ''); ?>>Auto Splicer</option>
                        <option value="Reel Form Inserter" data-select2-id="16" <?php echo (!empty($interested_products) && in_array("Reel Form Inserter", $interested_products) ? 'selected' : ''); ?>>Reel Form Inserter</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Date: * &nbsp;</label>
                    <input type="date" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo ($objExhibitions->getDate() != "" ? $objExhibitions->getDate() :
                                                                                                    date('Y-m-d')); ?>" class="form-control" />
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Message: * &nbsp;</label>
                    <textarea type="textarea" name="message" class="form-control"><?php echo $objExhibitions->getMessage(); ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objExhibitions->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <?php if ($dxa != "profile") { ?>
                <a href="<?php echo Redirect::getLink("exhibitions", "back", "list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>
        </div>


    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2()
        $('#form').validate({
            rules: {
                exhibition: "required",
                company_name: "required",
                first_name: "required",
                last_name: "required",
                address: "required",
                city: "required",
                state: "required",
                zip: "required",
                country: "required",
                code: "required",
                phone: "required",
                mobile: "required",
                email: "required",
                interested_products: "required",
                message: "required",
                date: "required"


            },
            messages: {

                exhibition: "Please enter Exhibition",
                company_name: "Please enter Company Name",
                first_name: "Please enter First Name",
                last_name: "Please enter Last Name",
                address: "Please enter Address",
                city: "Please enter City",
                email: "Please enter Email",
                state: "Please enter State",
                zip: "Please enter Zip",
                country: "Please enter Country",
                code: "Please enter Code",
                phone: "Please enter Phone",
                mobile: "Please enter Mobile",
                interested_products: "Please enter Interested Products",
                message: "Please enter Message",
                date: "Please enter Date"



            },
            submitHandler: function(form) {
                form.submit();
            }
        });


    });
    $('#date').Zebra_DatePicker({
        format: 'Y-m-d',
        pair: $('#Date'),
    });
</script>