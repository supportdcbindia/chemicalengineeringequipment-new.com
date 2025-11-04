<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label>LOM Lead</label>
                    <select name="lom_lead_id" class="form-control form-select">
                        <option disabled>Select LOM Lead</option>
                        <?php foreach ($lom_leadsList as $lom_leads) { ?>

                            <option value="<?php echo $lom_leads['id'];  ?>" <?php echo ($lom_leads['id'] == $objStates->getLom_lead_id() ? 'selected' : '') ?>>
                                <?php echo $lom_leads['name'];  ?>

                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>LOM Representative</label>
                    <select name="lom_represitative_id" class="form-control form-select">
                        <option disabled>Select LOM Representative</option>
                        <?php foreach ($lom_represitativesList as $lom_represitatives) { ?>

                            <option value="<?php echo $lom_represitatives['id'];  ?>" <?php echo ($lom_represitatives['id'] == $objStates->getLom_represitative_id() ? 'selected' : '') ?>>
                                <?php echo $lom_represitatives['name'];  ?>

                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label class="form-label">State Name:* &nbsp;</label>
                    <input type="text" name="state_name" value="<?php echo $objStates->getState_name(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label class="form-label">Sort Order: * &nbsp;</label>
                    <input type="text" name="sort_order" value="<?php echo $objStates->getSort_order(); ?>" class="form-control" />
                </div>
            </div>

        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objStates->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <?php if ($dxa != "profile") { ?>
                <a href="<?php echo Redirect::getLink("states", "back", "list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                lom_lead_id: "required",
                lom_represitative_id: "required",
                state_name: "required",
                sort_order: "required",


            },
            messages: {

                lom_lead_id: "Please Select LOM Lead",
                lom_represitative_id: "Please Select LOM Representative",
                state_name: "Please enter State Name",
                sort_order: "Please enter Sort Order",


            },

        });
    });
</script>